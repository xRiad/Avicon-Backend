<?php

namespace App\Models\FrontApi\Partners;

use Illuminate\Database\Eloquent\Model;

class PartnerTestimonial extends Model
{
    protected $appends = ['customer_photo_url', 'company_logo_url'];
    protected $hidden = ['company_logo', 'customer_photo', 'created_at', 'updated_at', 'status'];

    public function getCustomerPhotoUrlAttribute()
    {
        return $this->customer_photo ? asset('storage/' . $this->customer_photo) : null;
    }

    public function getCompanyLogoUrlAttribute()
    {
        return $this->company_logo ? asset('storage/' . $this->company_logo) : null;
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }
    public function translations()
    {
        return $this->hasMany(PartnerTestimonialTranslate::class);
    }

    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
