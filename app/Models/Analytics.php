<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Analytics extends Model
{
     protected $table = 'analytics';

    protected $fillable = [

        'user_id',
        'ad_id',
        'count',
        'type'
    ];
}
