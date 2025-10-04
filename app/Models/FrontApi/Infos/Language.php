<?php

namespace App\Models\FrontApi\Infos;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected $hidden = ['order', 'created_at', 'updated_at', 'status'];
}
