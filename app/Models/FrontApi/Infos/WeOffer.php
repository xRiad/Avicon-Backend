<?php

namespace App\Models\FrontApi\Infos;

use Illuminate\Database\Eloquent\Model;

class WeOffer extends Model
{
    protected $hidden = ['created_at', 'updated_at'];
    public function translations()
    {
        return $this->hasMany(WeOfferTranslate::class);
    }
}
