<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSettingHistory extends Model
{
    protected $fillable = [
        'site_setting_id',
        'data',
        'changed_by',
        'note',
    ];

    protected $casts = [
        'data' => 'array',
    ];

    public function siteSetting()
    {
        return $this->belongsTo(SiteSetting::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}