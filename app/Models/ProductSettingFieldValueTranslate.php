<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductSettingFieldValueTranslate extends Model
{
    protected $fillable = ['field', 'value', 'locale', 'product_setting_field_value_id'];
}
