<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VacancyType extends Model
{
    protected $fillable = ['status', 'order'];

    public function translations()
    {
        return $this->hasMany(VacancyTypeTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function Vacancies () {
        return $this->hasMany(Vacancy::class, 'vancy_type_id');
    }
}
