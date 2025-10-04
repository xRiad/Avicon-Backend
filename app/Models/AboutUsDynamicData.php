<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUsDynamicData extends Model
{
    protected $fillable = ['status', 'order', 'slug'];

    public function translations()
    {
        return $this->hasMany(AboutUsDynamicDataTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }
}
