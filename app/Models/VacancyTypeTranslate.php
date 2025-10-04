<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VacancyTypeTranslate extends Model
{
    protected $fillable = ['type', 'locale', 'vacancy_type_id'];
}
