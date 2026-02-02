<?php

namespace App\Http\Controllers;

use App\Models\CatalogProduct;
use App\Models\Client;
use App\Models\CreditApplication;
use App\Services\EnrollmentService;
use App\Services\OtpService;
use App\Services\VeriffService;
use Illuminate\Http\Request;

class CreditContinuationController extends Controller
{
    public function show(Request $request, CreditApplication $credit)
    {
        $user = $request->user();

        if ($user->hasRole('administrador_empresa') && $credit->company_id !== $user->company_id) {
            abort(403);
        }
        if ($user->hasRole('asesor') && $credit->advisor_id !== $user->id) {
            abort(403);
        }

        if ($credit->hasActiveCredit()) {
            return view('credits.active-credit-exists', compact('credit'));
        }

        if (!$credit->canContinue()) {
            return redirect()->route('credits.show', $credit)
                ->with('error', 'Esta solicitud no puede continuar.');
        }

        if (!$credit->company_id) {
            return redirect()->route('credits.show', $credit)
                ->with('error', 'Esta solicitud no tiene empresa asignada.');
        }

        $credit->load([
            'company', 'branch', 'advisor',
            'catalogProduct.brand', 'datacreditoReport', 'references',
        ]);

        $products = CatalogProduct::where('company_id', $credit->company_id)
            ->where('status', 'active')
            ->with(['category', 'brand'])
            ->get();

        return view('credits.continue', compact('credit', 'products'));
    }

    public function processStep(Request $request, CreditApplication $credit)
    {
        $step = (int) $request->input('step', 1);

        return match ($step) {
            1 => $this->processProductSelection($request, $credit),
            2 => $this->processVeriffStart($request, $credit),
            3 => $this->processSummaryConfirm($request, $credit),
            4 => $this->processContractSignature($request, $credit),
            5 => $this->processImei($request, $credit),
            6 => $this->processDeviceEnrollment($request, $credit),
            7 => $this->processFinalization($request, $credit),
            default => response()->json(['success' => false, 'error' => 'Paso invalido.']),
        };
    }

    public function calculateTerms(Request $request, CreditApplication $credit)
    {
        $validated = $request->validate([
            'catalog_product_id' => 'required|exists:catalog_products,id',
            'term_fortnights' => 'required|integer|in:6,12',
            'down_payment' => 'nullable|numeric|min:0',
        ]);

        $product = CatalogProduct::findOrFail($validated['catalog_product_id']);
        $credit->load('datacreditoReport');

        $devicePrice = (float) $product->sale_price;
        $score = $credit->datacreditoReport?->score ?? 0;
        $securityLevel = $product->security_level ?? 'bajo';

        $downPaymentPercent = $this->getDownPaymentPercent($score, $securityLevel);
        $downPaymentMin = max(100000, (int) ceil($devicePrice * ($downPaymentPercent / 100) / 1000) * 1000);
        $downPaymentMax = (int) floor($devicePrice * 0.5 / 1000) * 1000;

        if ($downPaymentMin > $downPaymentMax) {
            $downPaymentMin = $downPaymentMax;
        }

        $downPayment = $downPaymentMin;
        if (isset($validated['down_payment'])) {
            $custom = (int) round((float) $validated['down_payment'] / 1000) * 1000;
            if ($custom >= $downPaymentMin) {
                $downPayment = $custom;
            }
        }
        if ($downPayment > $downPaymentMax) {
            $downPayment = $downPaymentMax;
        }

        $financedAmount = $devicePrice - $downPayment;
        $biweeklyPayment = $financedAmount > 0
            ? (int) ceil($financedAmount / $validated['term_fortnights'] / 100) * 100
            : 0;

        return response()->json([
            'success' => true,
            'device_price' => $devicePrice,
            'down_payment' => $downPayment,
            'down_payment_min' => $downPaymentMin,
            'down_payment_max' => $downPaymentMax,
            'down_payment_percent' => $downPaymentPercent,
            'financed_amount' => $financedAmount,
            'term_fortnights' => (int) $validated['term_fortnights'],
            'biweekly_payment' => $biweeklyPayment,
            'interest_rate' => 0,
            'product_name' => $product->name,
            'product_model' => $product->model,
            'security_level' => $securityLevel,
        ]);
    }

    public function checkVeriffStatus(Request $request, CreditApplication $credit)
    {
        return response()->json([
            'status' => $credit->veriff_status,
            'verified' => $credit->isVeriffVerified(),
            'verified_at' => $credit->veriff_verified_at?->toIso8601String(),
        ]);
    }

    public function simulateVeriffApproval(Request $request, CreditApplication $credit)
    {
        $veriffService = app(VeriffService::class);
        $result = $veriffService->simulateApproval($credit);

        return response()->json($result);
    }

    public function sendContractOtp(Request $request, CreditApplication $credit)
    {
        if (!$credit->client_phone) {
            return response()->json(['success' => false, 'error' => 'No hay telefono del cliente registrado.']);
        }

        $otpService = app(OtpService::class);
        $result = $otpService->generate($credit->id, $credit->client_phone);

        if ($result['success']) {
            $code = \App\Models\CreditVerification::where('credit_application_id', $credit->id)
                ->where('type', 'otp')
                ->whereNull('verified_at')
                ->latest()
                ->value('code');

            $credit->update(['contract_signature_code' => $code]);
        }

        return response()->json($result);
    }

    public function verifyContractOtp(Request $request, CreditApplication $credit)
    {
        $validated = $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $otpService = app(OtpService::class);
        $result = $otpService->verify($credit->id, $credit->client_phone, $validated['code']);

        if ($result['success']) {
            $credit->update([
                'contract_signed_at' => now(),
                'continuation_step' => 4,
            ]);
        }

        return response()->json($result);
    }

    protected function processProductSelection(Request $request, CreditApplication $credit)
    {
        $validated = $request->validate([
            'catalog_product_id' => 'required|exists:catalog_products,id',
            'term_fortnights' => 'required|integer|in:6,12',
            'down_payment' => 'required|numeric|min:0',
        ]);

        $product = CatalogProduct::findOrFail($validated['catalog_product_id']);
        $credit->load('datacreditoReport');

        $devicePrice = (float) $product->sale_price;
        $score = $credit->datacreditoReport?->score ?? 0;
        $securityLevel = $product->security_level ?? 'bajo';

        $downPaymentPercent = $this->getDownPaymentPercent($score, $securityLevel);
        $downPaymentMin = max(100000, (int) ceil($devicePrice * ($downPaymentPercent / 100) / 1000) * 1000);
        $downPaymentMax = (int) floor($devicePrice * 0.5 / 1000) * 1000;
        if ($downPaymentMin > $downPaymentMax) {
            $downPaymentMin = $downPaymentMax;
        }
        $downPayment = (int) round((float) $validated['down_payment'] / 1000) * 1000;
        $downPayment = max($downPaymentMin, $downPayment);
        $downPayment = min($downPayment, $downPaymentMax);

        $financedAmount = $devicePrice - $downPayment;
        $biweeklyPayment = $financedAmount > 0
            ? (int) ceil($financedAmount / $validated['term_fortnights'] / 100) * 100
            : 0;

        $credit->update([
            'catalog_product_id' => $validated['catalog_product_id'],
            'device_price' => $devicePrice,
            'down_payment' => $downPayment,
            'down_payment_min' => $downPaymentMin,
            'financed_amount' => $financedAmount,
            'term_fortnights' => $validated['term_fortnights'],
            'interest_rate' => 0,
            'biweekly_payment' => $biweeklyPayment,
            'continuation_step' => 1,
        ]);

        return response()->json([
            'success' => true,
            'step' => 2,
        ]);
    }

    protected function processVeriffStart(Request $request, CreditApplication $credit)
    {
        if ($credit->isVeriffVerified()) {
            return response()->json([
                'success' => true,
                'step' => 3,
                'already_verified' => true,
            ]);
        }

        $veriffService = app(VeriffService::class);
        $session = $veriffService->createSession($credit);

        $credit->update(['continuation_step' => 2]);

        return response()->json([
            'success' => true,
            'veriff_url' => $session['url'],
            'session_id' => $session['session_id'],
            'simulated' => $session['simulated'] ?? false,
        ]);
    }

    protected function processSummaryConfirm(Request $request, CreditApplication $credit)
    {
        $credit->update(['continuation_step' => 3]);

        return response()->json([
            'success' => true,
            'step' => 4,
        ]);
    }

    protected function processContractSignature(Request $request, CreditApplication $credit)
    {
        if (!$credit->contract_signed_at) {
            return response()->json([
                'success' => false,
                'error' => 'El contrato aun no ha sido firmado. Verifica el codigo OTP primero.',
            ]);
        }

        $credit->update(['continuation_step' => 4]);

        return response()->json([
            'success' => true,
            'step' => 5,
        ]);
    }

    protected function processImei(Request $request, CreditApplication $credit)
    {
        $validated = $request->validate([
            'imei' => 'required|string|size:15|regex:/^\d{15}$/',
        ], [
            'imei.required' => 'El IMEI es obligatorio.',
            'imei.size' => 'El IMEI debe tener 15 digitos.',
            'imei.regex' => 'El IMEI solo debe contener numeros.',
        ]);

        $credit->update([
            'device_imei' => $validated['imei'],
            'continuation_step' => 5,
        ]);

        return response()->json([
            'success' => true,
            'step' => 6,
        ]);
    }

    protected function processDeviceEnrollment(Request $request, CreditApplication $credit)
    {
        if (!$credit->device_imei) {
            return response()->json([
                'success' => false,
                'error' => 'Primero debe ingresar el IMEI del dispositivo.',
            ]);
        }

        $enrollmentService = app(EnrollmentService::class);
        $result = $enrollmentService->enrollDevice($credit, $credit->device_imei);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'error' => $result['error'],
            ]);
        }

        $credit->update(['continuation_step' => 6]);

        return response()->json([
            'success' => true,
            'step' => 7,
            'device_id' => $result['device_id'],
        ]);
    }

    protected function processFinalization(Request $request, CreditApplication $credit)
    {
        $contractNumber = $credit->generateContractNumber();

        $client = Client::updateOrCreate(
            [
                'phone' => $credit->client_phone,
                'company_id' => $credit->company_id,
            ],
            [
                'branch_id' => $credit->branch_id,
                'advisor_id' => $credit->advisor_id,
                'first_name' => $credit->client_name,
                'last_name' => $credit->client_last_name,
                'email' => $credit->client_email,
                'address' => $credit->client_address,
                'city' => $credit->client_city,
                'state' => $credit->client_state,
                'monthly_income' => $credit->monthly_income,
                'status' => 'active',
            ]
        );

        $credentials = $client->setCredentials($credit->document_number);

        $credit->update([
            'client_id' => $client->id,
            'contract_number' => $contractNumber,
            'contract_generated_at' => now(),
            'status' => 'approved',
            'continuation_step' => 7,
        ]);

        return response()->json([
            'success' => true,
            'contract_number' => $contractNumber,
            'client_credentials' => [
                'username' => $credentials['username'],
                'password' => $credentials['password'],
            ],
        ]);
    }

    protected function getDownPaymentPercent(int $score, string $securityLevel): float
    {
        return match (true) {
            $score >= 700 && $securityLevel === 'alto' => 5.0,
            $score >= 700 && $securityLevel === 'medio' => 10.0,
            $score >= 700 => 15.0,
            $score >= 500 && $securityLevel === 'alto' => 10.0,
            $score >= 500 && $securityLevel === 'medio' => 15.0,
            $score >= 500 => 20.0,
            $securityLevel === 'alto' => 15.0,
            $securityLevel === 'medio' => 20.0,
            default => 30.0,
        };
    }
}
