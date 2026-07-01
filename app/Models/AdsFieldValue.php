<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdsFieldValue extends Model
{
    protected $fillable = [
        'ad_id',
        'field_id',
        'value',
    ];

    protected $casts = [
        'value' => 'array',
    ];

    public function ad()
    {
        return $this->belongsTo(AdsPost::class, 'ad_id');
    }

    public function field()
    {
        return $this->belongsTo(
            \App\Models\Admin\CategoryFormField::class,
            'field_id'
        );
    }
}