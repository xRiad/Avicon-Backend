<?php

namespace App\Models\FrontApi\Partners;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $appends = ['image_url', 'image_2_url', 'image_3_url'];
    protected $hidden = ['image', 'image_2', 'image_3', 'created_at', 'updated_at', 'order', 'status'];

    public function translations()
    {
        return $this->hasMany(PartnerTranslate::class);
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

    public function getImage3UrlAttribute()
    {
        return $this->image_3 ? url('storage/' . $this->image_3) : null;
    }

    public function testimonials()
    {
        return $this->hasMany(PartnerTestimonial::class);
    }

    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
