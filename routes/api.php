<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentIntegrationController;
use App\Http\Controllers\PartnerWebhookController;
Route::get('/test', function () {
    return response()->json([
        'message' => 'API routes are working!',
    ]);
});

Route::post('/students/import', [StudentIntegrationController::class, 'store']);    
Route::post('/partner/webhook', [PartnerWebhookController::class, 'store']);