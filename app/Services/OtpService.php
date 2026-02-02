<?php

namespace App\Services;

use App\Models\CreditVerification;

class OtpService
{
    protected EvolutionApiService $evolution;

    public function __construct(EvolutionApiService $evolution)
    {
        $this->evolution = $evolution;
    }

    public function generate(int $creditApplicationId, string $phone): array
    {
        // Invalidate previous OTPs for this application
        CreditVerification::where('credit_application_id', $creditApplicationId)
            ->where('type', 'otp')
            ->whereNull('verified_at')
            ->delete();

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $verification = CreditVerification::create([
            'credit_application_id' => $creditApplicationId,
            'phone' => $phone,
            'code' => $code,
            'type' => 'otp',
            'expires_at' => now()->addMinutes(5),
        ]);

        // Send via WhatsApp
        $platformName = \App\Models\PlatformSetting::get('platform_name', 'Dekredit');
        $message = "*{$platformName}*\n\nTu codigo de verificacion es: *{$code}*\n\nEste codigo expira en 5 minutos.\nNo compartas este codigo con nadie.";

        $result = $this->evolution->sendMessage($phone, $message);

        if (!$result['success']) {
            return ['success' => false, 'error' => $result['error'] ?? 'No se pudo enviar el codigo.'];
        }

        return ['success' => true, 'message' => 'Codigo enviado por WhatsApp.'];
    }

    public function verify(int $creditApplicationId, string $phone, string $code): array
    {
        $verification = CreditVerification::where('credit_application_id', $creditApplicationId)
            ->where('phone', $phone)
            ->where('code', $code)
            ->where('type', 'otp')
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$verification) {
            return ['success' => false, 'error' => 'Codigo invalido o expirado.'];
        }

        $verification->update(['verified_at' => now()]);

        return ['success' => true, 'message' => 'Codigo verificado correctamente.'];
    }
}
