<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Country extends Model
{
    protected $fillable = [

        'name',
        'slug',
        'image',
        'description'

    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($country) {

            $country->slug =
                Str::slug($country->name);

        });

        static::updating(function ($country) {

            $country->slug =
                Str::slug($country->name);

        });
    }

    public function states()
    {
        return $this->hasMany(
            State::class
        );
    }
}