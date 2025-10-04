<?php

namespace App\Models\FrontApi\Infos;

use Illuminate\Database\Eloquent\Model;

class ContactUsStaticData extends Model
{
    protected $hidden = ['created_at', 'updated_at'];
    public function translations()
    {
        return $this->hasMany(ContactUsStaticDataTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }
}
