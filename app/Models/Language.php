<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected $fillable = [
        'lang_name',
        'lang_code',
        'order',
        'status',
        'is_main_lang',
    ];
}
