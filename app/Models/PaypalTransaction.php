<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaypalTransaction extends Model
{
    protected $table = 'paypal_transaction';
    protected $fillable = [
        'user_id',
        'product_id',
        'paypal_order_id',
        'paypal_capture_id',
        'amount',
        'currency',
        'status',
        'raw_response'
    ];

    protected $casts = [
        'raw_response' => 'array'
    ];
}
