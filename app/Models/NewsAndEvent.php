<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsAndEvent extends Model
{
    protected $fillable = ['image', 'image_2', 'card_image', 'publish_date', 'publish_time', 'status'];
    protected $appends = ['image_url', 'image_2_url', 'card_image_url'];
    protected $hidden = ['image', 'image_2', 'card_image'];

    public function translations()
    {
        return $this->hasMany(NewsAndEventTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }


    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }


    public function getImage2UrlAttribute()
    {
        return $this->image_2 ? url('storage/' . $this->image_2) : null;
    }

    public function getCardImageUrlAttribute()
    {
        return $this->card_image ? url('storage/' . $this->card_image) : null;
    }
}
