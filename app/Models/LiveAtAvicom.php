<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveAtAvicom extends Model
{
    protected $fillable = ['image_1', 'image_2', 'image_3', 'video_link'];
    protected $appends = ['image_1_url', 'image_2_url', 'image_3_url'];
    protected $hidden = ['image_1', 'image_2', 'image_3'];

    public function translations()
    {
        return $this->hasMany(LiveAtAvicomTranslate::class);
    }

    public function getImage1UrlAttribute()
    {
        return $this->image_1 ? url('storage/' . $this->image_1) : null;
    }

    public function getImage2UrlAttribute()
    {
        return $this->image_2 ? url('storage/' . $this->image_2) : null;
    }

    public function getImage3UrlAttribute()
    {
        return $this->image_3 ? url('storage/' . $this->image_3) : null;
    }
}
