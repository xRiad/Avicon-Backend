<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolutionFaq extends Model
{
    protected $guarded = [];

    public function translations()
    {
        return $this->hasMany(SolutionFaqTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function solution()
    {
        return $this->belongsTo(Solution::class);
    }


}
