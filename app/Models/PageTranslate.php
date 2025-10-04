<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageTranslate extends Model
{
    protected $fillable = [ 'page_id', 'name','slug','seo_title','seo_keywords','seo_description', 'locale', 'show_on_header', 'show_on_footer', 'status'];
}
