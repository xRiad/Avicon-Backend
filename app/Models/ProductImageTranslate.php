<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImageTranslate extends Model
{
    protected $fillable = [
        'product_image_id',
        'locale',
        'full_name',
        'position',
        'comment',
        'image_alt_text'
    ];
}
