<?php

namespace App\Services;

use App\Models\CreditApplication;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EnrollmentService
{
    protected bool $simulated;

    public function __construct()
    {
        $this->simulated = filter_var(env('ENROLLMENT_SIMULATED', true), FILTER_VALIDATE_BOOLEAN);
    }

    public function enrollDevice(CreditApplication $application, string $imei): array
    {
        if (!preg_match('/^\d{15}$/', $imei)) {
            return [
                'success' => false,
                'error' => 'IMEI invalido. Debe tener 15 digitos numericos.',
            ];
        }

        if ($this->simulated) {
            return $this->simulatedEnrollment($application, $imei);
        }

        return $this->realEnrollment($application, $imei);
    }

    protected function simulatedEnrollment(CreditApplication $application, string $imei): array
    {
        $deviceId = 'DEV-' . strtoupper(substr(md5($imei), 0, 12));

        $response = [
            'simulated' => true,
            'imei' => $imei,
            'device_id' => $deviceId,
            'enrolled_at' => now()->toIso8601String(),
            'status' => 'enrolled',
        ];

        $application->update([
            'device_imei' => $imei,
            'enrollment_status' => 'enrolled',
            'enrollment_response' => $response,
            'enrolled_at' => now(),
        ]);

        return [
            'success' => true,
            'device_id' => $deviceId,
            'response' => $response,
        ];
    }

    protected function realEnrollment(CreditApplication $application, string $imei): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('ENROLLMENT_API_KEY'),
            ])->post(env('ENROLLMENT_API_URL') . '/enroll', [
                'imei' => $imei,
                'contract_number' => $application->contract_number,
            ]);

            $data = $response->json();

            $application->update([
                'device_imei' => $imei,
                'enrollment_status' => ($data['success'] ?? false) ? 'enrolled' : 'failed',
                'enrollment_response' => $data,
                'enrolled_at' => ($data['success'] ?? false) ? now() : null,
            ]);

            return $data;
        } catch (\Exception $e) {
            Log::error('Enrollment API error', ['message' => $e->getMessage()]);
            return [
                'success' => false,
                'error' => 'Error al conectar con el servicio de enrolamiento.',
            ];
        }
    }
}
