<?php

use App\Http\Controllers\FlutterwaveWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/webhooks/flutterwave', FlutterwaveWebhookController::class)
    ->middleware('throttle:120,1')
    ->name('webhooks.flutterwave');
