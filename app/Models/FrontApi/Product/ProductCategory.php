<?php

namespace App\Models\FrontApi\Product;

use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    protected $hidden = ['order', 'created_at', 'updated_at', 'status'];
    public function translations()
    {
        return $this->hasMany(ProductCategoryTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
