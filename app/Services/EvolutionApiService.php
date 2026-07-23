<?php

namespace App\Services;

use App\Models\PlatformSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EvolutionApiService
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $instance;

    public function __construct()
    {
        // Credentials are read from the database (editable from the admin UI)
        // and fall back to config/.env when they have not been set there yet.
        $this->baseUrl = rtrim($this->setting('whatsapp_url', config('services.evolution.url', '')), '/');
        $this->apiKey = $this->setting('whatsapp_key', config('services.evolution.key', ''));
        $this->instance = $this->setting('whatsapp_instance', config('services.evolution.instance', ''));
    }

    /**
     * Safely read a platform setting, tolerating a missing table (e.g. during
     * migrations or before the app is fully installed).
     */
    protected function setting(string $key, mixed $default = null): mixed
    {
        try {
            $value = PlatformSetting::get($key);
            return ($value === null || $value === '') ? $default : $value;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    /**
     * Whether the WhatsApp credentials have been configured at all.
     */
    public function isConfigured(): bool
    {
        return $this->baseUrl !== '' && $this->apiKey !== '' && $this->instance !== '';
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getInstance(): string
    {
        return $this->instance;
    }

    public function sendMessage(string $phone, string $message): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'error' => 'WhatsApp no esta configurado. Configura la conexion en Ajustes.'];
        }

        $phone = $this->formatPhone($phone);

        try {
            $response = $this->request()->post("{$this->baseUrl}/message/sendText/{$this->instance}", [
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
        if (!$this->isConfigured()) {
            return ['success' => false, 'exists' => false, 'error' => 'WhatsApp no esta configurado.'];
        }

        $phone = $this->formatPhone($phone);

        try {
            $response = $this->request()->post("{$this->baseUrl}/chat/whatsappNumbers/{$this->instance}", [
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

    /**
     * Current connection state of the WhatsApp instance.
     * Returns state = open | connecting | close | unknown.
     */
    public function getConnectionState(): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'state' => 'unconfigured', 'error' => 'WhatsApp no esta configurado.'];
        }

        try {
            $response = $this->request()->get("{$this->baseUrl}/instance/connectionState/{$this->instance}");

            if ($response->successful()) {
                $data = $response->json();
                $state = $data['instance']['state'] ?? ($data['state'] ?? 'unknown');
                return ['success' => true, 'state' => $state, 'data' => $data];
            }

            if ($response->status() === 404) {
                return ['success' => false, 'state' => 'not_found', 'error' => 'La instancia no existe en el servidor.'];
            }
            if ($response->status() === 401 || $response->status() === 403) {
                return ['success' => false, 'state' => 'unauthorized', 'error' => 'API Key invalida.'];
            }

            return ['success' => false, 'state' => 'error', 'error' => 'No se pudo consultar el estado.'];
        } catch (\Exception $e) {
            Log::error('Evolution API state error', ['message' => $e->getMessage()]);
            return ['success' => false, 'state' => 'error', 'error' => 'No se pudo conectar con el servidor de WhatsApp.'];
        }
    }

    /**
     * Ask Evolution API to connect the instance and return the pairing QR code
     * (base64 image) so the user can scan it with their phone.
     */
    public function connect(): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'error' => 'WhatsApp no esta configurado.'];
        }

        try {
            $response = $this->request()->get("{$this->baseUrl}/instance/connect/{$this->instance}");

            if ($response->successful()) {
                $data = $response->json();
                // Evolution returns the QR under different keys depending on version.
                $qr = $data['base64']
                    ?? ($data['qrcode']['base64'] ?? null);
                $pairingCode = $data['pairingCode']
                    ?? ($data['qrcode']['pairingCode'] ?? null);
                $state = $data['instance']['state'] ?? null;

                return [
                    'success' => true,
                    'qr' => $qr,
                    'pairing_code' => $pairingCode,
                    'state' => $state,
                    'data' => $data,
                ];
            }

            return ['success' => false, 'error' => 'No se pudo generar el codigo QR.'];
        } catch (\Exception $e) {
            Log::error('Evolution API connect error', ['message' => $e->getMessage()]);
            return ['success' => false, 'error' => 'No se pudo conectar con el servidor de WhatsApp.'];
        }
    }

    /**
     * Disconnect (logout) the WhatsApp session for the instance.
     */
    public function logout(): array
    {
        if (!$this->isConfigured()) {
            return ['success' => false, 'error' => 'WhatsApp no esta configurado.'];
        }

        try {
            $response = $this->request()->delete("{$this->baseUrl}/instance/logout/{$this->instance}");

            if ($response->successful()) {
                return ['success' => true];
            }

            return ['success' => false, 'error' => 'No se pudo cerrar la sesion de WhatsApp.'];
        } catch (\Exception $e) {
            Log::error('Evolution API logout error', ['message' => $e->getMessage()]);
            return ['success' => false, 'error' => 'Error de conexion.'];
        }
    }

    protected function request()
    {
        return Http::withHeaders([
            'apikey' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(20);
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
