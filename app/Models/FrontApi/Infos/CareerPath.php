<?php

namespace App\Models\FrontApi\Infos;

use Illuminate\Database\Eloquent\Model;

class CareerPath extends Model
{
    protected $appends = ['image_url'];
    protected $hidden = ['image' ,'order', 'created_at', 'updated_at', 'status'];

    public function translations()
    {
        return $this->hasMany(CareerPathTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }

    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
