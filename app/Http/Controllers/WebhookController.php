<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function payment(Request $request)
    {
        $data = $request->all();

        Payment::updateOrCreate(
            ['payment_id' => $data['payment_id']],
            [
                'event' => $data['event'],
                'status' => $data['status'],
                'amount' => $data['amount'],
                'currency' => $data['currency'],
                'customer_email' => $data['customer_email'] ?? null,
                'error_code' => $data['error_code'] ?? null,
                'error_message' => $data['error_message'] ?? null,
                'payment_timestamp' => $data['timestamp'] ?? now(),
            ]
        );

        return response()->json(['success' => true]);
    }
}
