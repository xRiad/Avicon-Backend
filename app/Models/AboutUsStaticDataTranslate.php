<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUsStaticDataTranslate extends Model
{
    protected $fillable = [
        'about_us_static_data_id',
        'locale',
        'top_text',
        'bottom_text',
        'image_alt_text',
    ];
}
