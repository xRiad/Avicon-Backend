<?php

namespace App\Models\FrontApi\Solutions;

use Illuminate\Database\Eloquent\Model;

class ApproachSolution extends Model
{
    protected $hidden = ['created_at', 'updated_at'];
    public function translations()
    {
        return $this->hasMany(ApproachSolutionTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }
}
