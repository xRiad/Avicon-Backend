<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolutionFaqTranslate extends Model
{
    protected $fillable = [
        'solution_faq_id',
        'locale',
        'question',
        'answer',
    ];
}
