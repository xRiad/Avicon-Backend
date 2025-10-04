<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BenefitOfOurSolutionTranslate extends Model
{
    protected $fillable = [
        'benefits_of_our_solution_id',
        'locale',
        'title',
        'description',
        'icon_alt_text',
    ];
}
