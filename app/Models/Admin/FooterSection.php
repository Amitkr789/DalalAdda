<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class FooterSection extends Model
{
    protected $table = 'footer_sections';

    protected $fillable = [

        'name',
        'slug',
        'status'

    ];

    /*
    =====================================
    AUTO SLUG
    =====================================
    */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($section) {

            $slug = Str::slug($section->name);

            $count = FooterSection::where('slug', 'LIKE', $slug . '%')
                ->where('id', '!=', $section->id)
                ->count();

            $section->slug = $count
                ? $slug . '-' . ($count + 1)
                : $slug;
        });
    }

    /*
    =====================================
    RELATION WITH CMS PAGES
    =====================================
    */
    public function pages()
{
    return $this->hasMany(
        \App\Models\Admin\CmsPage::class,
        'footer_section_id',
        'id'
    );
}
}