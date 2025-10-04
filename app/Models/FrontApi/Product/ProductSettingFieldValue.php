<?php

namespace App\Models\FrontApi\Product;

use Illuminate\Database\Eloquent\Model;

class ProductSettingFieldValue extends Model
{
    protected $hidden = ['created_at', 'updated_at'];
    public function translations()
    {
        return $this->hasMany(ProductSettingFieldValueTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function tab()
    {
        return $this->belongsTo(ProductSettingTab::class);
    }
}
