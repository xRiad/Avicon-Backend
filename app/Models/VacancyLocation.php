<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VacancyLocation extends Model
{
    protected $fillable = ['status', 'order'];

    public function translations()
    {
        return $this->hasMany(VacancyLocationTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function Vacancies () {
        return $this->hasMany('vacancies', 'vacancy_locatio_id');
    }
}
