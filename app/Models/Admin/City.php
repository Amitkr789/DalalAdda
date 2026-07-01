<?php
namespace App\Models\Admin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class City extends Model
{
    protected $fillable = [
        'state_id',
        'name',
        'slug'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($city) {
            if (empty($city->slug)) {
                $city->slug = Str::slug($city->name)
                    . '-' . strtolower(substr($city->name, -1));
            }
        });

        static::updating(function ($city) {
            $city->slug = Str::slug($city->name)
                . '-' . strtolower(substr($city->name, -1));
        });
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }
}