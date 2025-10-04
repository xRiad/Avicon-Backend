<?php

namespace App\Models\FrontApi\Infos;

use Illuminate\Database\Eloquent\Model;

class CareerPageStaticData extends Model
{
    protected $appends = ['image_url'];
    protected $hidden = ['image' ,'order', 'created_at', 'updated_at'];

    public function translations()
    {
        return $this->hasMany(CareerPageStaticDataTranslate::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }
}
