<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerTranslate extends Model
{
    protected $fillable = [
        'partner_id',
        'locale',
        'image_alt_text',
        'image_2_alt_text',
        'image_3_alt_text',
        'page_header',
        'page_footer',
        'seo_title',
        'seo_keywords',
        'seo_description',
        'overview_title',
        'overview_description',
        'slug',
    ];
}
