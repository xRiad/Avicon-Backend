<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BenefitsOfOurSolution extends Model
{
    protected $guarded = [];

    protected $appends = ['icon_url'];
    protected $hidden = ['icon'];
    public function translations()
    {
        return $this->hasMany(BenefitOfOurSolutionTranslate::class);
    }

    public function solution()
    {
        return $this->belongsTo(Solution::class);
    }

    public function getIconUrlAttribute()
    {
        return $this->icon ? asset('storage/' . $this->icon) : null;
    }

}
