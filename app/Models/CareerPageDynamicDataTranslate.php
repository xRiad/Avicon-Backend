<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerPageDynamicDataTranslate extends Model
{
    protected $fillable = [
        'career_page_dynamic_data_id',
        'locale',
        'title',
    ];
}
