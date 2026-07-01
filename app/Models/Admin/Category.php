<?php
namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\AdsPost;
use App\Models\Admin\SubCategory;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',          // "fa-solid fa-tag"
        'icon_color',    // "#4338ca"
        'is_featured',
        'featured_order'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($category) {
            $category->slug = Str::slug($category->name);
        });
        static::updating(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }

    public function ads()
    {
        return $this->hasMany(AdsPost::class, 'category_id');
    }

    public function subcategories()
    {
        return $this->hasMany(SubCategory::class, 'category_id');
    }
    public function form()
{
    return $this->hasOne(\App\Models\Admin\CategoryForm::class);
}
}