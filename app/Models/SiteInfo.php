<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteInfo extends Model
{
    protected $fillable = ['status', 'order', 'header_logo', 'footer_logo', 'favicon'];
    protected $appends = ['header_logo_url', 'footer_logo_url', 'favicon_url'];
    protected $hidden = ['header_logo', 'footer_logo', 'favicon'];

    public function translations()
    {
        return $this->hasMany(SiteInfoTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function getHeaderLogoUrlAttribute()
    {
        return $this->header_logo ? url('storage/' . $this->header_logo) : null;
    }

    public function getFooterLogoUrlAttribute()
    {
        return $this->footer_logo ? url('storage/' . $this->footer_logo) : null;
    }

    public function getFaviconUrlAttribute()
    {
        return $this->favicon ? url('storage/' . $this->favicon) : null;
    }
}
