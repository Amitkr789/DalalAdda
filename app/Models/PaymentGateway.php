<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class PaymentGateway extends Model
{
    protected $fillable = [
        'key', 'name', 'icon', 'is_active', 'config',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /*
    ==========================================
    CONFIG — encrypted JSON at rest.
    Controllers/views treat $gateway->config
    as a plain array — encryption is invisible
    outside the model.
    ==========================================
    */
    public function setConfigAttribute($value)
    {
        $this->attributes['config'] = Crypt::encryptString(
            is_array($value) ? json_encode($value) : $value
        );
    }

    public function getConfigAttribute($value)
    {
        if (!$value) return [];

        try {
            return json_decode(Crypt::decryptString($value), true) ?? [];
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getConfigValue($key, $default = null)
    {
        return $this->config[$key] ?? $default;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
