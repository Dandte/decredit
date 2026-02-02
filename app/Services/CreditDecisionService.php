<?php

namespace App\Services;

use App\Models\CreditApplication;

class CreditDecisionService
{
    public function evaluate(CreditApplication $application): array
    {
        $application->load(['datacreditoReport', 'references']);

        $report = $application->datacreditoReport;
        $score = $report?->score ?? 0;
        $riskLevel = $report?->risk_level ?? 'muy_alto';

        // Factor 1: DataCredito Score
        $scoreAnalysis = $this->analyzeScore($score);

        // Factor 2: Payment capacity
        $capacityAnalysis = $this->analyzeCapacity($application);

        // Factor 3: Previous credits in the same credit line
        $historyAnalysis = $this->analyzeHistory($application);

        // Factor 4: Valid references
        $referencesAnalysis = $this->analyzeReferences($application);

        // Decision logic
        $decision = $this->makeDecision($scoreAnalysis, $capacityAnalysis, $historyAnalysis, $referencesAnalysis);

        $details = [
            'score' => [
                'value' => $score,
                'risk_level' => $riskLevel,
                'status' => $scoreAnalysis['status'],
                'message' => $scoreAnalysis['message'],
            ],
            'capacity' => [
                'monthly_income' => $application->monthly_income,
                'monthly_expenses' => $application->monthly_expenses,
                'available' => $capacityAnalysis['available'],
                'ratio' => $capacityAnalysis['ratio'],
                'status' => $capacityAnalysis['status'],
                'message' => $capacityAnalysis['message'],
            ],
            'history' => [
                'active_credits' => $historyAnalysis['active_count'],
                'status' => $historyAnalysis['status'],
                'message' => $historyAnalysis['message'],
            ],
            'references' => [
                'total' => $referencesAnalysis['total'],
                'with_whatsapp' => $referencesAnalysis['with_whatsapp'],
                'status' => $referencesAnalysis['status'],
                'message' => $referencesAnalysis['message'],
            ],
            'decision' => $decision,
            'evaluated_at' => now()->toISOString(),
        ];

        // Update the application
        $application->update([
            'decision' => $decision,
            'decision_details' => $details,
            'status' => $decision === 'rejected' ? 'rejected' : ($decision === 'pre_approved' ? 'submitted' : 'in_review'),
        ]);

        return $details;
    }

    protected function analyzeScore(int $score): array
    {
        if ($score >= 700) {
            return ['status' => 'approved', 'passed' => true, 'message' => 'Score excelente. Bajo riesgo crediticio.'];
        }
        if ($score >= 500) {
            return ['status' => 'review', 'passed' => true, 'message' => 'Score moderado. Riesgo medio.'];
        }
        return ['status' => 'rejected', 'passed' => false, 'message' => 'Score bajo. Alto riesgo crediticio.'];
    }

    protected function analyzeCapacity(CreditApplication $application): array
    {
        $income = (float) ($application->monthly_income ?? 0);
        $expenses = (float) ($application->monthly_expenses ?? 0);
        $available = $income - $expenses;

        // Estimate biweekly payment (simple approximation)
        $estimatedBiweekly = $application->financed_amount > 0
            ? ($application->financed_amount * 1.3) / 12 // 30% interest over 12 fortnights
            : 0;
        $estimatedMonthly = $estimatedBiweekly * 2;

        $ratio = $estimatedMonthly > 0 ? round($available / $estimatedMonthly, 2) : 999;

        if ($ratio >= 1.5) {
            return ['available' => $available, 'ratio' => $ratio, 'status' => 'approved', 'passed' => true, 'message' => 'Capacidad de pago suficiente.'];
        }
        if ($ratio >= 1.0) {
            return ['available' => $available, 'ratio' => $ratio, 'status' => 'review', 'passed' => true, 'message' => 'Capacidad de pago justa. Requiere revision.'];
        }
        return ['available' => $available, 'ratio' => $ratio, 'status' => 'rejected', 'passed' => false, 'message' => 'Capacidad de pago insuficiente.'];
    }

    protected function analyzeHistory(CreditApplication $application): array
    {
        // Check for active credits with the same document number
        $activeCount = CreditApplication::where('document_number', $application->document_number)
            ->where('id', '!=', $application->id)
            ->whereIn('status', ['active', 'approved'])
            ->count();

        if ($activeCount === 0) {
            return ['active_count' => 0, 'status' => 'approved', 'passed' => true, 'message' => 'Sin creditos activos en la misma linea.'];
        }
        return ['active_count' => $activeCount, 'status' => 'rejected', 'passed' => false, 'message' => "Tiene {$activeCount} credito(s) activo(s) en la plataforma."];
    }

    protected function analyzeReferences(CreditApplication $application): array
    {
        $total = $application->references->count();
        $withWhatsapp = $application->references->where('has_whatsapp', true)->count();

        if ($total >= 2 && $withWhatsapp >= 2) {
            return ['total' => $total, 'with_whatsapp' => $withWhatsapp, 'status' => 'approved', 'passed' => true, 'message' => 'Referencias validas con WhatsApp verificado.'];
        }
        if ($total >= 2) {
            return ['total' => $total, 'with_whatsapp' => $withWhatsapp, 'status' => 'review', 'passed' => true, 'message' => 'Referencias proporcionadas pero no todas con WhatsApp.'];
        }
        return ['total' => $total, 'with_whatsapp' => $withWhatsapp, 'status' => 'rejected', 'passed' => false, 'message' => 'Referencias insuficientes.'];
    }

    protected function makeDecision(array $score, array $capacity, array $history, array $references): string
    {
        // Hard rejections
        if (!$history['passed']) return 'rejected';
        if ($score['status'] === 'rejected') return 'rejected';
        if ($capacity['status'] === 'rejected') return 'rejected';

        // Pre-approved: all green
        if ($score['status'] === 'approved' && $capacity['status'] === 'approved' && $references['status'] === 'approved') {
            return 'pre_approved';
        }

        // Everything else: manual review
        return 'in_review';
    }
}
