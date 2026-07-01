<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use App\Models\AdsFieldValue;
use App\Models\Admin\SubCategory;
use App\Models\Admin\CategoryFormField;
class CategoryForm extends Model
{
    protected $fillable = ['subcategory_id'];

    public function subcategory()
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function fields()
    {
        return $this->hasMany(CategoryFormField::class)
                    ->orderBy('sort_order');
    }
}