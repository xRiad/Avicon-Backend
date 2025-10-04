<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdventageTranslate extends Model
{
    protected $fillable = [
        'adventage_id',
        'locale',
        'title',
        'text',
        'icon_alt_text',
    ];
}
