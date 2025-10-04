<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhoWeAre extends Model
{
    protected $fillable = [
        'bg_image',
        'mobile_image', // ✅ əlavə olundu
    ];
    protected $appends = ['bg_image_url', 'mobile_image_url'];
    protected $hidden = ['bg_image', 'mobile_image'];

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
