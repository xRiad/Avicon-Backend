<?php

namespace App\Models\FrontApi\Product;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $appends = ['image_url'];
    protected $hidden = ['image', 'created_at', 'updated_at'];

    public function translations()
    {
        return $this->hasMany(ProductImageTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }

    public function product ()
    {
        return $this->belongsTo(Product::class);
    }
}
