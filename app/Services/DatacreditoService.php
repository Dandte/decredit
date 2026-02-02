<?php

namespace App\Services;

use App\Models\CreditApplication;
use App\Models\DatacreditoReport;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DatacreditoService
{
    protected bool $simulated;

    public function __construct()
    {
        $this->simulated = filter_var(env('DATACREDITO_SIMULATED', true), FILTER_VALIDATE_BOOLEAN);
    }

    public function consultScore(CreditApplication $application, string $documentType, string $documentNumber): DatacreditoReport
    {
        if ($this->simulated) {
            return $this->simulatedConsult($application, $documentType, $documentNumber);
        }

        return $this->realConsult($application, $documentType, $documentNumber);
    }

    protected function simulatedConsult(CreditApplication $application, string $documentType, string $documentNumber): DatacreditoReport
    {
        // Simulated score: deterministic based on document number for consistency
        $seed = crc32($documentNumber);
        $score = 150 + ($seed % 751); // Range: 150-900

        $riskLevel = match (true) {
            $score >= 700 => 'bajo',
            $score >= 500 => 'medio',
            $score >= 300 => 'alto',
            default => 'muy_alto',
        };

        $rawResponse = [
            'simulated' => true,
            'score' => $score,
            'risk_level' => $riskLevel,
            'document_type' => $documentType,
            'document_number' => $documentNumber,
            'consulted_at' => now()->toISOString(),
            'factors' => [
                'payment_history' => $score >= 600 ? 'positive' : 'negative',
                'credit_utilization' => $score >= 500 ? 'normal' : 'high',
                'credit_age' => $score >= 400 ? 'adequate' : 'short',
                'recent_inquiries' => $score >= 300 ? 'few' : 'many',
            ],
        ];

        return DatacreditoReport::create([
            'credit_application_id' => $application->id,
            'document_type' => $documentType,
            'document_number' => $documentNumber,
            'score' => $score,
            'risk_level' => $riskLevel,
            'raw_response' => $rawResponse,
            'consulted_at' => now(),
        ]);
    }

    protected function realConsult(CreditApplication $application, string $documentType, string $documentNumber): DatacreditoReport
    {
        // Real API integration - placeholder for future
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('DATACREDITO_API_KEY'),
            ])->post(env('DATACREDITO_API_URL') . '/consult', [
                'document_type' => $documentType,
                'document_number' => $documentNumber,
            ]);

            $data = $response->json();

            return DatacreditoReport::create([
                'credit_application_id' => $application->id,
                'document_type' => $documentType,
                'document_number' => $documentNumber,
                'score' => $data['score'] ?? null,
                'risk_level' => $data['risk_level'] ?? null,
                'raw_response' => $data,
                'consulted_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('DataCredito API error', ['message' => $e->getMessage()]);
            throw $e;
        }
    }
}
