<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'logo',
        'favicon',
        'primary_color',
        'secondary_color',
        'accent_color',
        'heading_font',
        'body_font',
    ];

    public function histories()
    {
        return $this->hasMany(SiteSettingHistory::class)->latest();
    }

    /*
    ==================================================
    Singleton accessor — poori app me hamesha yahi
    row use hoti hai. Pehli baar call hone par
    default row apne aap ban jaati hai.
    ==================================================
    */
    public static function current(): self
    {
        return static::query()->first() ?? static::create([
            'site_name' => config('app.name', 'My Site'),
        ]);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('uploads/site/' . $this->logo) : null;
    }

    public function getFaviconUrlAttribute(): ?string
    {
        return $this->favicon ? asset('uploads/site/' . $this->favicon) : null;
    }
}