<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentOrder extends Model
{
    protected $fillable = [
        'user_id', 'subscription_id', 'gateway', 'amount', 'credits',
        'gateway_order_id', 'gateway_payment_id', 'status', 'meta',
    ];

    protected $casts = [
        'meta'   => 'array',
        'amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }
}
