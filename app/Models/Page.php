<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['show_on_header', 'show_on_footer', 'status', 'order', 'seo_links', 'seo_scripts'];

    public function translations()
    {
        return $this->hasMany(PageTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }
}
