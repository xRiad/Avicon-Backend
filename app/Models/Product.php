<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['image', 'status', 'order', 'category_id'];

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
        return $this->hasMany(ProductCategory::class);
    }
}
