<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'payment_id',
        'event',
        'status',
        'amount',
        'currency',
        'customer_email',
        'error_code',
        'error_message',
        'payment_timestamp',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_timestamp' => 'datetime',
    ];
}
