<?php
namespace App\Models\FrontApi\Adventage;

use Illuminate\Database\Eloquent\Model;

class Adventage extends Model
{
    protected $appends = ['icon_url'];
    protected $hidden = ['icon', 'order', 'created_at', 'updated_at'];

    public function translations()
    {
        return $this->hasMany(AdventageTranslate::class);
    }

    public function getIconUrlAttribute()
    {
        return $this->icon ? url('storage/' . $this->icon) : null;
    }

    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('order');
        });
    }
}
