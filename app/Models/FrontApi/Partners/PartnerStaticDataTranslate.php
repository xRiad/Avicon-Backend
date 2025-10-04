<?php

namespace App\Models\FrontApi\Partners;

use Illuminate\Database\Eloquent\Model;

class PartnerStaticDataTranslate extends Model
{
    // protected $hidden = ['partner_id', 'locale', 'created_at', 'updated_at', 'seo_title', 'status'];
    protected $hidden = ['partner_static_data_id', 'created_at', 'updated_at'];
}
