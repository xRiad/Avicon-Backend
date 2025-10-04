<?php

namespace App\Models\FrontApi\Solutions;

use Illuminate\Database\Eloquent\Model;

class BenefitsOfOurSolution extends Model
{
    protected $appends = ['icon_url'];
    protected $hidden = ['icon', 'created_at', 'updated_at', 'status', 'order'];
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

    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
