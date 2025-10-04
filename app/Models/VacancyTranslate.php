<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VacancyTranslate extends Model
{
    protected $fillable = ['vacancy_id', 'title', 'requirements', 'image_alt_text', 'locale', 'slug', 'seo_title', 'seo_keywords', 'seo_description'];
}
