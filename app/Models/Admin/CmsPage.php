<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\FooterSection;
class CmsPage extends Model
{
    protected $table = 'cms_pages';

    protected $fillable = [

        'title',
        'slug',
        'content',
        'meta_title',
        'meta_description',
        'schema_markup',
        'gallery',
        'footer_section',
        'footer_section_id',
        'status'
    ];

    protected $casts = [

        'gallery' => 'array'
    ];

/*
=====================================
FOOTER SECTION RELATION
=====================================
*/
public function footerSection()
{
    return $this->belongsTo(
        FooterSection::class,
        'footer_section_id'
    );
}
}
