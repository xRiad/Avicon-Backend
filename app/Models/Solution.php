<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solution extends Model
{
    protected $fillable = [
        'card_icon',
        'inner_image',
        'status',
        'order',
        'page_header',
        'page_footer', // YENİ əlavə olunan sahələr
        'card_icon_image_alt_text',
        'inner_image_alt_text'
    ];
    protected $appends = ['card_icon_url', 'inner_image_url'];
    protected $hidden = ['card_icon', 'inner_image'];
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


    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }

    public function getCardIconUrlAttribute()
    {
        return $this->card_icon ? url('storage/' . $this->card_icon) : null;
    }

    public function getInnerImageUrlAttribute()
    {
        return $this->inner_image ? url('storage/' . $this->inner_image) : null;
    }

    public function applications()
    {
        return $this->hasMany(PartnerApplication::class);
    }
}
