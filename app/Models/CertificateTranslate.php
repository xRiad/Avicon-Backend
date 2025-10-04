<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateTranslate extends Model
{
    protected $fillable = ['certificate_id', 'locale', 'title', 'image_alt_text', 'slug', 'seo_title', 'seo_description', 'seo_keywords'];
}
