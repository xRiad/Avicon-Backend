<?php

namespace App\Models\FrontApi\Infos;

use Illuminate\Database\Eloquent\Model;

class WhoWeAre extends Model
{
    protected $appends = ['bg_image_url', 'mobile_image_url'];
    protected $hidden = ['bg_image', 'mobile_image', 'created_at', 'updated_at'];

    public function translations()
    {
        return $this->hasMany(WhoWeAreTranslate::class);
    }

    public function getBgImageUrlAttribute()
    {
        return $this->bg_image ? url('storage/' . $this->bg_image) : null;
    }

    public function getMobileImageUrlAttribute()
    {
        return $this->mobile_image ? url('storage/' . $this->mobile_image) : null;
    }
}
