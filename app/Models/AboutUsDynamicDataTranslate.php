<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUsDynamicDataTranslate extends Model
{
    protected $fillable = [
        'about_us_dynamic_data_id',
        'locale',
        'title',
    ];
}
