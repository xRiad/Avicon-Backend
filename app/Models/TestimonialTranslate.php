<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestimonialTranslate extends Model
{
    protected $fillable = [
        'testimonial_id',
        'locale',
        'full_name',
        'position',
        'comment',
    ];
}
