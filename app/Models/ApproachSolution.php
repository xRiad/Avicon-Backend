<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ApproachSolutionTranslate; // bu vacibdir!
use App\Models\Solution;

class ApproachSolution extends Model
{
    protected $fillable = ['solution_id'];

    public function translations()
    {
        return $this->hasMany(ApproachSolutionTranslate::class);
    }

    public function solution()
    {
        return $this->belongsTo(Solution::class);
    }
}
