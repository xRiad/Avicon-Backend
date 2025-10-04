<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectStaticDataTranslate extends Model
{
    protected $fillable = [
        'text_left',
        'text_right',
        'locale',
        'project_static_data_id'
    ];
}
