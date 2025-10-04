<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;

class Testimonial extends Model implements TranslatableContract
{
    use Translatable;

    protected $fillable = [
        'company_logo',
        'customer_photo',
        'status',
        'order',
    ];

    public array $translatedAttributes = ['full_name', 'position', 'comment'];

    protected $appends = ['customer_photo_url', 'company_logo_url'];
    protected $hidden = ['company_logo', 'customer_photo'];

    public function getCustomerPhotoUrlAttribute()
    {
        return $this->customer_photo ? asset('storage/' . $this->customer_photo) : null;
    }

    public function getCompanyLogoUrlAttribute()
    {
        return $this->company_logo ? asset('storage/' . $this->company_logo) : null;
    }
}
