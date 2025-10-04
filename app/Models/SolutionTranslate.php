<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolutionTranslate extends Model
{
    protected $fillable = [
        'solution_id',
        'locale',
        'title',
        'slug',
        'seo_title',
        'seo_keywords',
        'seo_description',
        'card_description',
    ];
}
