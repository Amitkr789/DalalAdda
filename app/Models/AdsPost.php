<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\SubCategory;
use App\Models\Admin\Country;
use App\Models\Admin\State;
use App\Models\Admin\City;
use App\Models\AdsFieldValue;

class AdsPost extends Model
{
   protected $table = 'ads';
   protected $fillable = [
    'user_id',
    'category_id',
    'subcategory_id', // ADD THIS
    'title',
    'description',
    'keyword',
    'meta_keywords',
    'services',
    'attention_to',
    'places',
    'locations',
    'credits',
    'status',
    'approval_status',   // NEW — admin accept / reject
    'rejection_reason',  // NEW — optional note when rejected
    'images',
    'phone_number',
    'whatsapp_number',
    'subscription_id',
    'social_links',
     'is_featured',
    'featured_order',
     'slug',
    'pck',
    'phone_verified',
    'whatsapp_verified',
    'ad_type',
    'telegram',
];
 protected $casts = [
        'services' => 'array',
        'attention_to' => 'array',
        'places' => 'array',
        'locations' => 'array',
        'images' => 'array',
        'meta_keywords' => 'array',
        'social_links' => 'array',

    ];
    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function category()
{
    return $this->belongsTo(
        \App\Models\Admin\Category::class,
        'category_id'
    );
}
public function subscription()
{
    return $this->belongsTo(
        \App\Models\Admin\Keyword::class,
        'subscription_id'
    );
}
public function isExpired()
{
    if (!$this->subscription) {
        return false;
    }

    return now()->greaterThan(
        $this->created_at->addDays(
            $this->subscription->days
        )
    );
}
public function subcategory()
{
    return $this->belongsTo(
        SubCategory::class,
        'subcategory_id'
    );
}
public function country()
{
    return $this->belongsTo(
        Country::class,
        'country_id'
    );
}

public function state()
{
    return $this->belongsTo(
        State::class,
        'state_id'
    );
}

public function city()
{
    return $this->belongsTo(
        City::class,
        'city_id'
    );
}
public function dynamicFields()
{
    return $this->hasMany(AdsFieldValue::class, 'ad_id');
}
}
