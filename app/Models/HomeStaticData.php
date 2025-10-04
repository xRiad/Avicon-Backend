<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeStaticData extends Model
{
    public function translations()
    {
        return $this->hasMany(HomeStaticDataTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }
}
