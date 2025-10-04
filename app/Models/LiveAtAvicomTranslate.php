<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveAtAvicomTranslate extends Model
{
    protected $fillable = [
        'live_at_avicom_id',
        'locale',
        'image_1_alt_text',
        'image_2_alt_text',
        'image_3_alt_text',
    ];
}
