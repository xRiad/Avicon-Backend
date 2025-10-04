<?php

namespace App\Models\FrontApi\Solutions;

use Illuminate\Database\Eloquent\Model;
use App\Models\FrontApi\Solutions\SolutionTranslate;
use App\Models\FrontApi\Solutions\ApproachSolution;
use App\Models\FrontApi\Solutions\BenefitsOfOurSolution;
class Solution extends Model
{

    protected $appends = ['card_icon_url', 'inner_image_url'];
    protected $hidden = ['card_icon', 'inner_image', 'created_at', 'updated_at', 'order', 'status'];
    public function translations()
    {
        return $this->hasMany(SolutionTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    public function approachSolutions()
    {
        return $this->hasMany(ApproachSolution::class);
    }

    public function benefits()
    {
        return $this->hasMany(BenefitsOfOurSolution::class);
    }

    public function solutionFaqs()
    {
        return $this->hasMany(SolutionFaq::class);
    }

    public function getCardIconUrlAttribute()
    {
        return $this->card_icon ? url('storage/' . $this->card_icon) : null;
    }

    public function getInnerImageUrlAttribute()
    {
        return $this->inner_image ? url('storage/' . $this->inner_image) : null;
    }

    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}