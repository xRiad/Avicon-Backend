<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Award extends Model
{
    protected $fillable = ['image', 'status', 'order', 'file'];
    protected $appends = ['image_url', 'file_url'];
    protected $hidden = ['image', 'file'];

    public function translations()
    {
        return $this->hasMany(AwardTranslate::class);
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
