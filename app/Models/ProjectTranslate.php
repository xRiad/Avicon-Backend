<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectTranslate extends Model
{
    protected $fillable = ['title', 'description', 'image_alt_text', 'locale', 'project_id'];
}
