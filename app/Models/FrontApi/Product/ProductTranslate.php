<?php

namespace App\Models\FrontApi\Product;

use Illuminate\Database\Eloquent\Model;

class ProductTranslate extends Model
{
    protected $hidden = ['product_id', 'created_at', 'updated_at'];
}
