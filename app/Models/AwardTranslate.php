<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AwardTranslate extends Model
{
    protected $fillable = ['award_id', 'locale', 'title', 'image_alt_text'];
}
