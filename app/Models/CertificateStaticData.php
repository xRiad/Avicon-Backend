<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateStaticData extends Model
{
    protected $fillable = ['title'];

    public function translations()
    {
        return $this->hasMany(CertificateStaticDataTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }
}
