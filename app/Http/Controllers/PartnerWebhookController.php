<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PartnerWebhookController extends Controller
{
    public function store(Request $request)
    {
        // Get the shared secret from configuration
        $secret = config('services.partner.webhook_secret');

        if (empty($secret)) {
            return response()->json([
                'message' => 'Webhook secret is not configured.',
            ], 500);
        }

        // Get the signature sent by the external system
        $signature = $request->header('X-Signature');

        if (!$signature) {
            return response()->json([
                'message' => 'Missing webhook signature.',
            ], 401);
        }

        // Calculate the expected HMAC signature
        $payload = $request->getContent();

        $expectedSignature = hash_hmac(
            'sha256',
            $payload,
            $secret
        );

        // Compare signatures securely
        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json([
                'message' => 'Invalid webhook signature.',
            ], 401);
        }

        // Validate event information
        $validator = Validator::make($request->all(), [
            'event' => ['required', 'string', 'max:100'],
            'data' => ['required', 'array'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Invalid webhook payload.',
                'errors' => $validator->errors(),
            ], 422);
        }

        return response()->json([
            'message' => 'Webhook received and verified successfully.',
            'event' => $request->input('event'),
            'data' => $request->input('data'),
        ], 202);
    }
}
