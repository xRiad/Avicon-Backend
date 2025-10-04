<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Indexing extends Model
{
    // protected $casts = [
    //     'index' => 'boolean',
    //     'follow' => 'boolean',
    // ];
    protected $fillable = ['seo_scripts', 'seo_header', 'index', 'follow'];
}
