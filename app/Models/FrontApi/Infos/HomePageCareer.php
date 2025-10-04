<?php

namespace App\Models\FrontApi\Infos;

use Illuminate\Database\Eloquent\Model;

class HomePageCareer extends Model
{
    protected $appends = ['image_url'];
    protected $hidden = ['created_at', 'updated_at'];

    public function translations()
    {
        return $this->hasMany(HomePageCareerTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }
}
