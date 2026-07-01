<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class subscription extends Model
{
    protected $table = 'subscription';
    protected $fillable =[
        'title',
        'credits',
        'amount',
        'description',
        'status'
    ];

}
