<?php
namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\AdsFieldValue;
class CategoryFormField extends Model
{
    protected $fillable = [
        'category_form_id', 'name', 'label',
        'type', 'options', 'is_required',
        'sort_order', 'placeholder',
    ];

    protected $casts = [
        'options'     => 'array',
        'is_required' => 'boolean',
    ];

    // Auto-generate snake_case name from label
    protected static function boot()
    {
        parent::boot();
        static::saving(function ($field) {
            if (empty($field->name)) {
                $field->name = Str::snake($field->label);
            }
        });
    }
    public function values()
{
    return $this->hasMany(
        \App\Models\AdsFieldValue::class,
        'field_id'
    );
}
}