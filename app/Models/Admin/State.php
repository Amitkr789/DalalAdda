<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class State extends Model
{
    protected $fillable = [

        'country_id',
        'name',
        'slug'

    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($state) {

            $state->slug =
                Str::slug($state->name);

        });

        static::updating(function ($state) {

            $state->slug =
                Str::slug($state->name);

        });
    }

    public function country()
    {
        return $this->belongsTo(
            Country::class
        );
    }

    public function cities()
    {
        return $this->hasMany(
            City::class
        );
    }
}