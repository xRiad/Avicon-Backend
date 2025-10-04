<?php

namespace App\Models\FrontApi\Solutions;

use Illuminate\Database\Eloquent\Model;

class SolutionFaq extends Model
{
    protected $hidden = ['created_at', 'updated_at', 'status', 'order'];
    public function translations()
    {
        return $this->hasMany(SolutionFaqTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }

    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
