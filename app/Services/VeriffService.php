<?php

namespace App\Services;

use App\Models\CreditApplication;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class VeriffService
{
    protected bool $simulated;

    public function __construct()
    {
        $this->simulated = (bool) config('services.veriff.simulated', true);
    }

    public function createSession(CreditApplication $application): array
    {
        if ($this->simulated) {
            return $this->simulatedCreateSession($application);
        }

        return $this->realCreateSession($application);
    }

    public function getStatus(string $sessionId): array
    {
        if ($this->simulated) {
            return ['status' => 'approved'];
        }

        try {
            $response = Http::withHeaders([
                'X-AUTH-CLIENT' => config('services.veriff.key'),
            ])->get(config('services.veriff.url') . '/v1/sessions/' . $sessionId);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Veriff API error', ['message' => $e->getMessage()]);
            throw $e;
        }
    }

    public function validateWebhook(string $signature, string $payload): bool
    {
        $hash = hash_hmac('sha256', $payload, config('services.veriff.shared_secret'));
        return hash_equals($hash, $signature);
    }

    public function processWebhook(array $payload): void
    {
        $sessionId = $payload['verification']['id'] ?? null;
        if (!$sessionId) {
            return;
        }

        $status = match ($payload['verification']['status'] ?? null) {
            'approved' => 'approved',
            'declined' => 'declined',
            'resubmission_requested' => 'declined',
            'expired' => 'expired',
            default => 'pending',
        };

        $application = CreditApplication::where('veriff_session_id', $sessionId)->first();

        if ($application) {
            $application->update([
                'veriff_status' => $status,
                'veriff_verified_at' => $status === 'approved' ? now() : null,
                'veriff_response' => $payload,
            ]);
        }
    }

    public function simulateApproval(CreditApplication $application): array
    {
        $application->update([
            'veriff_status' => 'approved',
            'veriff_verified_at' => now(),
            'veriff_response' => [
                'simulated' => true,
                'status' => 'approved',
                'verified_at' => now()->toIso8601String(),
                'person' => [
                    'firstName' => $application->client_name,
                    'lastName' => $application->client_last_name,
                    'idNumber' => $application->document_number,
                ],
            ],
        ]);

        return [
            'success' => true,
            'status' => 'approved',
            'message' => 'Identidad verificada exitosamente (simulado).',
        ];
    }

    protected function simulatedCreateSession(CreditApplication $application): array
    {
        $sessionId = 'veriff_sim_' . Str::random(24);

        $application->update([
            'veriff_session_id' => $sessionId,
            'veriff_status' => 'pending',
        ]);

        return [
            'success' => true,
            'session_id' => $sessionId,
            'url' => null,
            'simulated' => true,
        ];
    }

    protected function realCreateSession(CreditApplication $application): array
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'X-AUTH-CLIENT' => config('services.veriff.key'),
            ])->post(config('services.veriff.url') . '/v1/sessions', [
                'verification' => [
                    'callback' => config('services.veriff.callback_url'),
                    'person' => [
                        'firstName' => $application->client_name,
                        'lastName' => $application->client_last_name,
                        'idNumber' => $application->document_number,
                    ],
                    'timestamp' => now()->toIso8601String(),
                ],
            ]);

            $data = $response->json();
            $sessionId = $data['verification']['id'];

            $application->update([
                'veriff_session_id' => $sessionId,
                'veriff_status' => 'pending',
            ]);

            return [
                'success' => true,
                'session_id' => $sessionId,
                'url' => $data['verification']['url'],
                'simulated' => false,
            ];
        } catch (\Exception $e) {
            Log::error('Veriff API error', ['message' => $e->getMessage()]);
            throw $e;
        }
    }
}
