<?php

namespace App\Models\FrontApi\Certificate;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $appends = ['image_url', 'file_url'];
    protected $hidden = ['file', 'image', 'order', 'created_at', 'updated_at'];

    public function translations()
    {
        return $this->hasMany(CertificateTranslate::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }

    public function getFileUrlAttribute()
    {
        return $this->file ? url('storage/' . $this->file) : null;
    }

    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
