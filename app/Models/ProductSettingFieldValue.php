<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductSettingFieldValue extends Model
{
    protected $fillable = ['product_setting_tab_id', 'status', 'order', 'product_id'];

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
