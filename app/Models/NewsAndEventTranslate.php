<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsAndEventTranslate extends Model
{
    protected $fillable = [
        'news_and_event_id',
        'locale',
        'title',
        'card_description',
        'image_alt_text',
        'image_2_alt_text',
        'card_image_alt_text',
        'description',
        'description_bottom',
        'description_middle',
        'slug',
        'card_description',
        'seo_title',
        'seo_description',
        'seo_keywords'
    ];
}
