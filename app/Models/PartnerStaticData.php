<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerStaticData extends Model
{
    protected $fillable = ['number_of_partners', 'number_of_local_partners', 'number_of_international_partners'];

    public function translations()
    {
        return $this->hasMany(PartnerStaticDataTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

}
