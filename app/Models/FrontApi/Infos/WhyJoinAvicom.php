<?php

namespace App\Models\FrontApi\Infos;

use Illuminate\Database\Eloquent\Model;

class WhyJoinAvicom extends Model
{
    protected $appends = ['image_url'];
    protected $hidden = ['image', 'created_at', 'updated_at', 'status'];

    public function translations()
    {
        return $this->hasMany(WhyJoinAvicomTranslate::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }
    
    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
