<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerApplication extends Model
{
    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'solution_id',
        'company',
        'position',
        'file_path',
        'letter',
    ];

    protected $hidden = ['solution_id'];

    public function solution()
    {
        return $this->belongsTo(Solution::class);
    }

}
