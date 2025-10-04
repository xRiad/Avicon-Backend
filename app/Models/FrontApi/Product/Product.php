<?php

namespace App\Models\FrontApi\Product;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $hidden = ['order', 'created_at', 'updated_at', 'status'];
    public function translations()
    {
        return $this->hasMany(ProductTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function specifications()
    {
        return $this->hasMany(ProductSettingFieldValue::class);
    }

    public function tabs()
    {
        return $this->belongsToMany(ProductSettingTab::class, 'product_tab', 'product_id', 'tab_id');
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
