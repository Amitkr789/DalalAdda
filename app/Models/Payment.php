<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [

        'qr_code',

        'contact_image',

        'note',

        'status'

    ];
}