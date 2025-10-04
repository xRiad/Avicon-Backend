<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeOffer extends Model
{
    protected $guarded = [];

    public function translations()
    {
        return $this->hasMany(WeOfferTranslate::class);
    }
}
