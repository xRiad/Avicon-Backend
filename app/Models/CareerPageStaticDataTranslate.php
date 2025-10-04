<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerPageStaticDataTranslate extends Model
{
    protected $fillable = [
        'career_page_static_data_id',
        'locale',
        'title',
        'text',
        'image_alt_text'
    ];
}
