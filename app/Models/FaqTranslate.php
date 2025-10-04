<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaqTranslate extends Model
{
    protected $fillable = [
        'faq_id',
        'locale',
        'question',
        'answer',
    ];
    protected $hidden = ['created_at', 'updated_at'];
}
