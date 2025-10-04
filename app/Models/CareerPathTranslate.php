<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerPathTranslate extends Model
{
    protected $fillable = ['career_path_id', 'title', 'description', 'locale', 'image_alt_text'];
}
