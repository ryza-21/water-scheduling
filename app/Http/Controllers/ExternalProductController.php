<?php
namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExternalProductController extends Controller
{
    public function index()
    {
        try {
            $baseUrl = rtrim(
                config('services.dummyjson.base_url'),
                '/'
            );

          $response = Http::acceptJson()
    ->connectTimeout(10)
    ->timeout(30)
    ->retry(2, 300, throw: false)
    ->get($baseUrl . '/products', [
        'limit' => 10,
    ]);

            if ($response->failed()) {
                Log::warning('External product API failed.', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return response()->json([
                    'message' => 'Unable to retrieve products.',
                ], 502);
            }

            $products = collect(
                $response->json('products', [])
            )
                ->take(10)
                ->map(function ($product) {
                    return [
                        'id' => $product['id'] ?? null,
                        'name' => $product['title'] ?? 'Unknown',
                        'price' => $product['price'] ?? 0,
                    ];
                })
                ->values();

            return response()->json([
                'data' => $products,
            ]);

      } catch (ConnectionException $e) {

    Log::error('External API connection failed.', [
        'message' => $e->getMessage(),
    ]);

    return response()->json([
        'message' => 'External service is unavailable.',
        'error' => config('app.debug')
            ? $e->getMessage()
            : null,
    ], 503);
}
    }
}
