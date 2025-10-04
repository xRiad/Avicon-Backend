<?php

namespace App\Models\FrontApi\Award;

use Illuminate\Database\Eloquent\Model;

class Award extends Model
{
    protected $appends = ['file_url', 'image_url'];
    protected $hidden = ['file', 'image', 'order', 'created_at', 'updated_at'];

    public function translations()
    {
        return $this->hasMany(AwardTranslate::class);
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
