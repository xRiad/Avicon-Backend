<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhyJoinAvicom extends Model
{
    protected $guarded = [];

    protected $appends = ['image_url'];
    protected $hidden = ['image'];

    public function translations()
    {
        return $this->hasMany(WhyJoinAvicomTranslate::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }
}
