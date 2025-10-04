<?php

namespace App\Models\FrontApi\Projects;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $appends = ['image_url'];
    protected $hidden = ['image', 'created_at', 'updated_at', 'order', 'status'];

    public function translations()
    {
        return $this->hasMany(ProjectTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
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
