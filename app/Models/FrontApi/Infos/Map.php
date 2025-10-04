<?php
namespace App\Models\FrontApi\Infos;

use Illuminate\Database\Eloquent\Model;

class Map extends Model
{
    protected $hidden = ['order', 'created_at', 'updated_at', 'status'];

    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
