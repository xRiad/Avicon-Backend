<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    protected $fillable = ['status', 'order'];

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
}
