<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\UserWallet;
use App\Models\WalletTransaction;
use App\Models\AdsPost;
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
          'name',
            'email',
            'phone',
            'password',
            'otp',

            'profile_photo',
            'bio',
            'locations',
            'address',
            'whatsapp_number',
            'instagram',
            'telegram',
            'facebook',
            'website',
            'social_links',
            'slug',
            'pck',
            'is_verified',
            'is_blocked',
            'hide_phone',
    'hide_whatsapp',
            ];

            protected $casts = [

    'locations' => 'array',

];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }
    public function wallet()
        {
            return $this->hasOne(UserWallet::class, 'user_id');
        }

    public function transactions()
        {
            return $this->hasMany(
                WalletTransaction::class,
                'user_id'
            )->latest();
        }
        public function ads()
{
    return $this->hasMany(
        AdsPost::class,
        'user_id'
    );
}
}
