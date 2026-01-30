<?php

use App\Http\Controllers\WebhookController;
use App\Models\Payment;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $payments = Payment::latest()->get();
    return view('home', compact('payments'));
});

Route::post('/api/webhook/payment', [WebhookController::class, 'payment']);
