<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhyJoinAvicomTranslate extends Model
{
    protected $fillable = [
        'why_join_avicom_id',
        'locale',
        'title',
        'description',
        'image_alt_text',
    ];
}
