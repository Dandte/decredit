<?php

namespace App\Http\Controllers;

use App\Services\VeriffService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VeriffWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $signature = $request->header('X-HMAC-SIGNATURE', '');
        $payload = $request->getContent();

        $veriffService = app(VeriffService::class);

        if (!$veriffService->validateWebhook($signature, $payload)) {
            Log::warning('Veriff webhook: Invalid signature');
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $data = json_decode($payload, true);
        $veriffService->processWebhook($data);

        return response()->json(['success' => true]);
    }
}
