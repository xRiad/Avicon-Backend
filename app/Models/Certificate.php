<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = ['file', 'image', 'status', 'order'];
    protected $appends = ['file_url', 'image_url'];
    protected $hidden = ['image', 'file'];

    public function translations()
    {
        return $this->hasMany(CertificateTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }

    public function getFileUrlAttribute()
    {
        return $this->file ? url('storage/' . $this->file) : null;
    }
}
