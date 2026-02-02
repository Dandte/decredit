<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\CatalogProduct;
use App\Models\Client;
use App\Models\CreditApplication;
use App\Models\CreditReference;
use App\Services\CreditDecisionService;
use App\Services\DatacreditoService;
use App\Services\EvolutionApiService;
use App\Services\OtpService;
use Illuminate\Http\Request;

class CreditApplicationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = CreditApplication::with(['client', 'advisor', 'catalogProduct', 'company', 'branch']);

        if ($user->hasRole('administrador_empresa')) {
            $query->where('company_id', $user->company_id);
        } elseif ($user->hasRole('asesor')) {
            $query->where('advisor_id', $user->id);
        }

        $applications = $query->latest()->paginate(15);
        return view('credits.index', compact('applications'));
    }

    public function create(Request $request)
    {
        $user = $request->user();

        // Only one active draft per advisor (token not used and not expired)
        $latestDraft = CreditApplication::where('advisor_id', $user->id)
            ->where('status', 'draft')
            ->whereNull('client_id')
            ->whereNull('token_used_at')
            ->where('token_expires_at', '>', now())
            ->latest()
            ->first();

        return view('credits.create', compact('latestDraft'));
    }

    public function generateDraft(Request $request)
    {
        $user = $request->user();

        if (!$user->company_id || !$user->branch_id) {
            return redirect()->route('credits.create')
                ->with('error', 'Tu usuario debe tener empresa y sucursal asignada para generar solicitudes.');
        }

        // Check if there's already an active draft
        $existing = CreditApplication::where('advisor_id', $user->id)
            ->where('status', 'draft')
            ->whereNull('client_id')
            ->whereNull('token_used_at')
            ->where('token_expires_at', '>', now())
            ->first();

        if ($existing) {
            return redirect()->route('credits.create')->with('info', 'Ya tienes una solicitud activa.');
        }

        // Create a minimal draft with token
        CreditApplication::create([
            'advisor_id' => $user->id,
            'company_id' => $user->company_id,
            'branch_id' => $user->branch_id,
            'client_id' => null,
            'catalog_product_id' => null,
            'device_price' => 0,
            'down_payment' => 0,
            'financed_amount' => 0,
            'term_fortnights' => 6,
            'biweekly_payment' => 0,
            'interest_rate' => 0,
            'status' => 'draft',
        ]);

        return redirect()->route('credits.create');
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'catalog_product_id' => 'required|exists:catalog_products,id',
            'branch_id' => 'nullable|exists:branches,id',
            'device_price' => 'required|numeric|min:0',
            'down_payment' => 'required|numeric|min:0',
            'term_fortnights' => 'required|integer|in:6,12',
            'interest_rate' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $financed = $validated['device_price'] - $validated['down_payment'];
        $biweekly = round($financed * (1 + $validated['interest_rate'] / 100) / $validated['term_fortnights'], 2);

        $client = Client::findOrFail($validated['client_id']);

        CreditApplication::create([
            'client_id' => $validated['client_id'],
            'advisor_id' => $user->hasRole('asesor') ? $user->id : $client->advisor_id ?? $user->id,
            'company_id' => $client->company_id,
            'branch_id' => $validated['branch_id'] ?? $client->branch_id,
            'catalog_product_id' => $validated['catalog_product_id'],
            'device_price' => $validated['device_price'],
            'down_payment' => $validated['down_payment'],
            'financed_amount' => $financed,
            'term_fortnights' => $validated['term_fortnights'],
            'biweekly_payment' => $biweekly,
            'interest_rate' => $validated['interest_rate'],
            'status' => 'draft',
            'notes' => $validated['notes'],
        ]);

        return redirect()->route('credits.index')->with('success', 'Solicitud de credito creada correctamente.');
    }

    public function show(Request $request, CreditApplication $credit)
    {
        $user = $request->user();
        if ($user->hasRole('administrador_empresa') && $credit->company_id !== $user->company_id) {
            abort(403);
        }
        if ($user->hasRole('asesor') && $credit->advisor_id !== $user->id) {
            abort(403);
        }

        $credit->load(['client', 'advisor', 'catalogProduct', 'company', 'branch', 'reviewer', 'references', 'datacreditoReport']);
        return view('credits.show', compact('credit'));
    }

    public function updateStatus(Request $request, CreditApplication $credit)
    {
        $user = $request->user();
        $validated = $request->validate([
            'status' => 'required|in:submitted,in_review,approved,rejected,active,cancelled',
        ]);

        $newStatus = $validated['status'];

        if ($newStatus === 'submitted' && $user->hasRole('asesor')) {
            $credit->update(['status' => 'submitted', 'submitted_at' => now()]);
        } elseif (in_array($newStatus, ['approved', 'rejected', 'in_review']) && $user->hasAnyRole(['admin', 'administrador_empresa'])) {
            $credit->update([
                'status' => $newStatus,
                'reviewed_at' => now(),
                'reviewed_by' => $user->id,
            ]);
        } elseif ($newStatus === 'cancelled') {
            $credit->update(['status' => 'cancelled']);
        }

        return redirect()->route('credits.show', $credit)->with('success', 'Estado actualizado.');
    }

    // Public: show the form for a specific token
    public function publicForm(string $token)
    {
        $credit = CreditApplication::where('token', $token)->firstOrFail();

        if (!$credit->isTokenValid()) {
            return view('credits.token-expired');
        }

        // Mark token as used (one-time access)
        $credit->markTokenUsed();

        $credit->load(['references', 'datacreditoReport']);
        return view('credits.public-form', compact('credit'));
    }

    // Public: process each step of the form
    public function publicFormStep(Request $request, string $token)
    {
        $credit = CreditApplication::where('token', $token)->firstOrFail();
        $step = (int) $request->input('step', 1);

        return match ($step) {
            1 => $this->processStep1($request, $credit),
            3 => $this->processStep3($request, $credit),
            4 => $this->processStep4($request, $credit),
            5 => $this->processStep5($request, $credit),
            default => response()->json(['success' => false, 'error' => 'Paso invalido.']),
        };
    }

    protected function processStep1(Request $request, CreditApplication $credit)
    {
        $validated = $request->validate([
            'document_type' => 'required|in:CC,CE',
            'document_number' => 'required|string|max:20',
            'terms_accepted' => 'accepted',
            'data_auth_accepted' => 'accepted',
        ], [
            'document_type.required' => 'Selecciona el tipo de documento.',
            'document_number.required' => 'Ingresa el numero de documento.',
            'terms_accepted.accepted' => 'Debes aceptar los terminos y condiciones.',
            'data_auth_accepted.accepted' => 'Debes autorizar la consulta en centrales de riesgo.',
        ]);

        // Check if this document already has an active credit
        $hasActive = CreditApplication::where('document_number', $validated['document_number'])
            ->where('id', '!=', $credit->id)
            ->whereIn('status', ['active', 'approved'])
            ->exists();

        if ($hasActive) {
            return response()->json([
                'success' => false,
                'error' => 'Este documento ya tiene un credito activo. No es posible iniciar una nueva solicitud.',
                'blocked' => true,
            ], 422);
        }

        $credit->update([
            'document_type' => $validated['document_type'],
            'document_number' => $validated['document_number'],
            'terms_accepted_at' => now(),
            'data_auth_accepted_at' => now(),
            'current_step' => 2,
        ]);

        return response()->json(['success' => true, 'step' => 2]);
    }

    // Send OTP via WhatsApp
    public function sendOtp(Request $request, string $token)
    {
        $credit = CreditApplication::where('token', $token)->firstOrFail();

        $validated = $request->validate([
            'phone' => 'required|string|max:20',
        ], [
            'phone.required' => 'Ingresa el numero de celular.',
        ]);

        $credit->update(['client_phone' => $validated['phone']]);

        $otpService = app(OtpService::class);
        $result = $otpService->generate($credit->id, $validated['phone']);

        return response()->json($result);
    }

    // Verify OTP and consult DataCredito
    public function verifyOtp(Request $request, string $token)
    {
        $credit = CreditApplication::where('token', $token)->firstOrFail();

        $validated = $request->validate([
            'phone' => 'required|string|max:20',
            'code' => 'required|string|size:6',
        ]);

        $otpService = app(OtpService::class);
        $result = $otpService->verify($credit->id, $validated['phone'], $validated['code']);

        if (!$result['success']) {
            return response()->json($result);
        }

        // OTP verified, now consult DataCredito
        $datacreditoService = app(DatacreditoService::class);
        $report = $datacreditoService->consultScore($credit, $credit->document_type, $credit->document_number);

        $credit->update(['current_step' => 3]);

        // Check if DataCredito rejects directly
        $blocked = $report->score < 200;

        return response()->json([
            'success' => true,
            'otp_verified' => true,
            'datacredito' => [
                'score' => $report->score,
                'risk_level' => $report->risk_level,
                'blocked' => $blocked,
            ],
        ]);
    }

    // Check if a phone number has WhatsApp
    public function checkWhatsapp(Request $request, string $token)
    {
        CreditApplication::where('token', $token)->firstOrFail();

        $validated = $request->validate([
            'phone' => 'required|string|max:20',
        ]);

        $evolution = app(EvolutionApiService::class);
        $result = $evolution->checkNumberStatus($validated['phone']);

        return response()->json([
            'success' => $result['success'],
            'has_whatsapp' => $result['exists'] ?? false,
        ]);
    }

    protected function processStep3(Request $request, CreditApplication $credit)
    {
        $validated = $request->validate([
            'references' => 'required|array|size:2',
            'references.*.full_name' => 'required|string|max:255',
            'references.*.phone' => 'required|string|max:20',
            'references.*.relationship' => 'required|string|max:100',
            'references.*.has_whatsapp' => 'required|boolean',
        ], [
            'references.required' => 'Debes agregar 2 referencias.',
            'references.*.full_name.required' => 'El nombre de la referencia es obligatorio.',
            'references.*.phone.required' => 'El telefono de la referencia es obligatorio.',
            'references.*.relationship.required' => 'El parentesco es obligatorio.',
        ]);

        // Delete existing references and create new ones
        $credit->references()->delete();
        foreach ($validated['references'] as $ref) {
            CreditReference::create([
                'credit_application_id' => $credit->id,
                'full_name' => $ref['full_name'],
                'phone' => $ref['phone'],
                'relationship' => $ref['relationship'],
                'has_whatsapp' => $ref['has_whatsapp'],
            ]);
        }

        $credit->update(['current_step' => 4]);

        return response()->json(['success' => true, 'step' => 4]);
    }

    protected function processStep4(Request $request, CreditApplication $credit)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_last_name' => 'required|string|max:255',
            'client_email' => 'nullable|email|max:255',
            'client_address' => 'nullable|string|max:500',
            'client_city' => 'nullable|string|max:100',
            'client_state' => 'nullable|string|max:100',
            'income_source' => 'required|in:empleado,independiente,pensionado,otro',
            'monthly_income' => 'required|numeric|min:0',
            'monthly_expenses' => 'required|numeric|min:0',
        ], [
            'client_name.required' => 'El nombre es obligatorio.',
            'client_last_name.required' => 'El apellido es obligatorio.',
            'income_source.required' => 'Selecciona el origen de ingresos.',
            'monthly_income.required' => 'Ingresa tus ingresos mensuales.',
            'monthly_expenses.required' => 'Ingresa tus gastos mensuales.',
        ]);

        $credit->update(array_merge($validated, ['current_step' => 5]));

        return response()->json(['success' => true, 'step' => 5]);
    }

    protected function processStep5(Request $request, CreditApplication $credit)
    {
        $decisionService = app(CreditDecisionService::class);
        $details = $decisionService->evaluate($credit);

        return response()->json([
            'success' => true,
            'decision' => $details['decision'],
            'details' => $details,
        ]);
    }
}
