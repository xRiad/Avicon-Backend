<?php

namespace App\Models\FrontApi\Projects;

use Illuminate\Database\Eloquent\Model;

class ProjectStaticData extends Model
{
    public function translations()
    {
        return $this->hasMany(ProjectStaticDataTranslate::class);
    }

    public function translation($locale)
    {
        return $this->translations()->where('locale', $locale)->first();
    }
}
