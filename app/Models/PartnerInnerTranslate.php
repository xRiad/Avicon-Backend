<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerInnerTranslate extends Model
{
    protected $fillable = [
        'partner_inner_id',
        'locale',
        'title',
        'text',
        'slug',
        'seo_title',
        'seo_keywords',
        'seo_description',
        'overview_title',
        'overview_description',
        'image_alt_text',
    ];
    
}
