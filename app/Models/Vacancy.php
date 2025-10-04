<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    protected $fillable = ['status', 'order', 'vacancy_type_id', 'vacancy_locatio_id'];

    public function location () {
        return $this->belongsTo(VacancyLocation::class, 'vacancy_locatio_id');
    }

    public function type () {
        return $this->belongsTo(VacancyType::class, 'vacancy_type_id');
    }

    public function translations()
    {
        return $this->hasMany(VacancyTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }
}
