<?php

namespace App\Models\FrontApi\Infos;

use Illuminate\Database\Eloquent\Model;

class NewsAndEvent extends Model
{
    protected $appends = ['image_url', 'image_2_url'];
    protected $hidden = ['image', 'image_2'];

    public function translations()
    {
        return $this->hasMany(NewsAndEventTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }


    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }


    public function getImage2UrlAttribute()
    {
        return $this->image_2 ? url('storage/' . $this->image_2) : null;
    }
}
