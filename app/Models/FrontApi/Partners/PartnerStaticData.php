<?php

namespace App\Models\FrontApi\Partners;

use Illuminate\Database\Eloquent\Model;

class PartnerStaticData extends Model
{
    protected $hidden = ['created_at', 'updated_at'];
    public function translations()
    {
        return $this->hasMany(PartnerStaticDataTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }
}
