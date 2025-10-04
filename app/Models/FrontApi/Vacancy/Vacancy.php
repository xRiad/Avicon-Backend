<?php

namespace App\Models\FrontApi\Vacancy;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    protected $hidden = ['created_at', 'updated_at', 'status', 'order'];
    public function translations()
    {
        return $this->hasMany(VacancyTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function location () {
        return $this->belongsTo(VacancyLocation::class, 'vacancy_locatio_id');
    }

    public function type () {
        return $this->belongsTo(VacancyType::class, 'vacancy_type_id');
    }
}
