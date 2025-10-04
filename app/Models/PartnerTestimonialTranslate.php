<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerTestimonialTranslate extends Model
{
    protected $fillable = [
        'partner_testimonial_id',
        'locale',
        'full_name',
        'position',
        'comment',
    ];
}
