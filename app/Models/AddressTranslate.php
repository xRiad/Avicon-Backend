<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AddressTranslate extends Model
{
    protected $fillable = [
        'address_id',
        'address',
        'locale',
    ];
}
