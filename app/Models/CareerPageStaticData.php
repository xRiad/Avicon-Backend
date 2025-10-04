<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerPageStaticData extends Model
{
    protected $fillable = ['image'];
    protected $appends = ['image_url'];
    protected $hidden = ['image'];

    public function translations()
    {
        return $this->hasMany(CareerPageStaticDataTranslate::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }
}
