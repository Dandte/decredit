<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EvolutionApiService
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $instance;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.evolution.url', env('EVOLUTION_API_URL', '')), '/');
        $this->apiKey = config('services.evolution.key', env('EVOLUTION_API_KEY', ''));
        $this->instance = config('services.evolution.instance', env('EVOLUTION_INSTANCE', ''));
    }

    public function sendMessage(string $phone, string $message): array
    {
        $phone = $this->formatPhone($phone);

        try {
            $response = Http::withHeaders([
                'apikey' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/message/sendText/{$this->instance}", [
                'number' => $phone,
                'text' => $message,
            ]);

            if ($response->successful()) {
                return ['success' => true, 'data' => $response->json()];
            }

            Log::warning('Evolution API send failed', ['phone' => $phone, 'status' => $response->status(), 'body' => $response->body()]);
            return ['success' => false, 'error' => 'No se pudo enviar el mensaje.'];
        } catch (\Exception $e) {
            Log::error('Evolution API error', ['message' => $e->getMessage()]);
            return ['success' => false, 'error' => 'Error de conexion con WhatsApp.'];
        }
    }

    public function checkNumberStatus(string $phone): array
    {
        $phone = $this->formatPhone($phone);

        try {
            $response = Http::withHeaders([
                'apikey' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/chat/whatsappNumbers/{$this->instance}", [
                'numbers' => [$phone],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $exists = false;
                if (is_array($data)) {
                    foreach ($data as $item) {
                        if (isset($item['exists']) && $item['exists']) {
                            $exists = true;
                            break;
                        }
                    }
                }
                return ['success' => true, 'exists' => $exists];
            }

            return ['success' => false, 'exists' => false, 'error' => 'No se pudo verificar el numero.'];
        } catch (\Exception $e) {
            Log::error('Evolution API check error', ['message' => $e->getMessage()]);
            return ['success' => false, 'exists' => false, 'error' => 'Error de conexion.'];
        }
    }

    protected function formatPhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        // If starts with 0, remove it
        if (str_starts_with($phone, '0')) {
            $phone = substr($phone, 1);
        }
        // Add Colombia country code if not present
        if (!str_starts_with($phone, '57')) {
            $phone = '57' . $phone;
        }
        return $phone;
    }
}
