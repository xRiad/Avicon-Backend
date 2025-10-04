<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhoWeAreTranslate extends Model
{
    protected $fillable = [
        'who_we_are_id',
        'locale',
        'text_first',
        'text_second',
        'bg_image_alt_text',      // ✅ əlavə olundu
        'mobile_image_alt_text',  // ✅ əlavə olundu
    ];
}
