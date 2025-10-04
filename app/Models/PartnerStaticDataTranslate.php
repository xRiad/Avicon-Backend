<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerStaticDataTranslate extends Model
{
    protected $fillable = [
        'partner_static_data_id',
        'locale',
    ];
}
