<?php

namespace App\Models\FrontApi\Product;

use Illuminate\Database\Eloquent\Model;

class ProductSettingTab extends Model
{
    protected $hidden = ['order', 'created_at', 'updated_at', 'status'];
    public function translations()
    {
        return $this->hasMany(ProductSettingTabTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function productSettingFieldsValues()
    {
        return $this->hasMany(ProductSettingFieldValue::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_tab');
    }

    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
