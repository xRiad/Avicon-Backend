<?php

namespace App\Models\FrontApi\Product;

use Illuminate\Database\Eloquent\Model;

class ProductSettingTabTranslate extends Model
{
    protected $table = 'product_setting_tabs_translates';
    protected $hidden = ['product_setting_tab_id', 'created_at', 'updated_at'];
}
