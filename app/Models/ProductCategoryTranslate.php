<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCategoryTranslate extends Model
{
    protected $fillable = ['product_category_id', 'title', 'locale', 'slug', 'seo_title', 'seo_keywords' ,'seo_description'];    
}
