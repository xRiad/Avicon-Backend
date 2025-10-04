<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VacancyLocationTranslate extends Model
{
    protected $fillable = ['city', 'locale', 'vacancy_location_id'];
}
