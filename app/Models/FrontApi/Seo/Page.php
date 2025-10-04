<?php
namespace App\Models\FrontApi\Seo;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $hidden = ['created_at', 'updated_at', 'status'];
    public function translations()
    {
        return $this->hasMany(PageTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }
}
