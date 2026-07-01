<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Admin\CategoryForm;
use App\Models\Admin\Category;
class SubCategory extends Model
{
    protected $table = 'sub_categories';

    protected $fillable = [
        'category_id',
        'name',
        'slug'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($sub) {
            $sub->slug = Str::slug($sub->name);
        });

        static::updating(function ($sub) {
            $sub->slug = Str::slug($sub->name);
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // SubCategory ka form (category_form_fields ke saath)
    public function form()
    {
        return $this->hasOne(CategoryForm::class, 'subcategory_id');
    }
}