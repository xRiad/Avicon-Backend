<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductSettingTab extends Model
{
    protected $fillable = ['product_id', 'status', 'order'];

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
        return $this->belongsToMany(Product::class, 'product_tab', 'tab_id', 'product_id');
    }
}
