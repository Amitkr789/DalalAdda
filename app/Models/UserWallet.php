<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class UserWallet extends Model
{
    protected $table = 'user_wallet';
    protected $fillable =[
        'user_id',
        'credits'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
