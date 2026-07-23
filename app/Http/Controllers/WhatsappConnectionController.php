<?php

namespace App\Http\Controllers;

use App\Models\PlatformSetting;
use App\Services\EvolutionApiService;
use Illuminate\Http\Request;

class WhatsappConnectionController extends Controller
{
    /**
     * Show the WhatsApp connection page.
     */
    public function edit()
    {
        $settings = [
            'whatsapp_url' => PlatformSetting::get('whatsapp_url', config('services.evolution.url', '')),
            'whatsapp_key' => PlatformSetting::get('whatsapp_key', config('services.evolution.key', '')),
            'whatsapp_instance' => PlatformSetting::get('whatsapp_instance', config('services.evolution.instance', '')),
        ];

        $service = app(EvolutionApiService::class);

        return view('settings.whatsapp', [
            'settings' => $settings,
            'isConfigured' => $service->isConfigured(),
        ]);
    }

    /**
     * Save the WhatsApp / Evolution API credentials.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'whatsapp_url' => ['required', 'url', 'max:255'],
            'whatsapp_key' => ['required', 'string', 'max:255'],
            'whatsapp_instance' => ['required', 'string', 'max:100'],
        ]);

        PlatformSetting::set('whatsapp_url', rtrim($validated['whatsapp_url'], '/'));
        PlatformSetting::set('whatsapp_key', $validated['whatsapp_key']);
        PlatformSetting::set('whatsapp_instance', $validated['whatsapp_instance']);

        return back()->with('success', 'Credenciales de WhatsApp guardadas correctamente.');
    }

    /**
     * Return the current connection state (JSON, polled by the page).
     */
    public function status(EvolutionApiService $service)
    {
        return response()->json($service->getConnectionState());
    }

    /**
     * Request a QR code to link the WhatsApp account (JSON).
     */
    public function qr(EvolutionApiService $service)
    {
        return response()->json($service->connect());
    }

    /**
     * Test the connection to the Evolution API server.
     */
    public function test(EvolutionApiService $service)
    {
        $result = $service->getConnectionState();

        return response()->json($result);
    }

    /**
     * Log the WhatsApp session out (disconnect the phone).
     */
    public function disconnect(EvolutionApiService $service)
    {
        return response()->json($service->logout());
    }
}
