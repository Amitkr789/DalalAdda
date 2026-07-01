<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Keyword extends Model
{
    protected $table = 'keywords';

    protected $fillable = [
        'keyword',
        'plan_key',
        'credits',
        'days',
        'boost',
        'description',
        'status',
    ];
}