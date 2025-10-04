<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'cover_letter',
        'cv_path',
    ];
}
