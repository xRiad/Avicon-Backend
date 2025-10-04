<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductTranslate extends Model
{
    protected $fillable = ['product_id', 'title', 'description', 'image_alt_text', 'locale', 'slug', 'card_description', 'seo_title', 'seo_keywords', 'seo_description', 'card_description'];
}
