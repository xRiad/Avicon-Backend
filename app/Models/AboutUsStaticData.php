<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUsStaticData extends Model
{
    protected $fillable = ['image'];
    protected $appends = ['image_url'];
    protected $hidden = ['image'];

    public function translations()
    {
        return $this->hasMany(AboutUsStaticDataTranslate::class);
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
