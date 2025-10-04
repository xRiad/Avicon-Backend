<?php

namespace App\Models\FrontApi\Infos;

use Illuminate\Database\Eloquent\Model;

class CareerPageDynamicData extends Model
{
    protected $hidden = ['order', 'created_at', 'updated_at', 'status'];

    public function translations()
    {
        return $this->hasMany(CareerPageDynamicDataTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
