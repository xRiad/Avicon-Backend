<?php

namespace App\Models\FrontApi\Vacancy;

use Illuminate\Database\Eloquent\Model;

class VacancyType extends Model
{
    protected $hidden = ['created_at', 'updated_at', 'status', 'order'];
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

    // Off for now
    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
