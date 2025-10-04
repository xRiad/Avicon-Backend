<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateStaticDataTranslate extends Model
{
    protected $fillable = [
        'title',
        'locale',
        'certificate_static_data_id',
    ];
}
