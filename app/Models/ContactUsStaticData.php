<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactUsStaticData extends Model
{
    protected $fillable = ['title', 'description'];

    public function translations()
    {
        return $this->hasMany(ContactUsStaticDataTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }
}
