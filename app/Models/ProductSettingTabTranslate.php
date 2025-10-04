<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductSettingTabTranslate extends Model
{
    protected $table = 'product_setting_tabs_translates';
    protected $fillable = ['product_setting_tab_id', 'title', 'locale'];
}
