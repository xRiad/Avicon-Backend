<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adventage extends Model
{
    protected $fillable = ['icon', 'status', 'order', 'icon_alt_text'];
    protected $appends = ['icon_url'];
    protected $hidden = ['icon'];

    public function translations()
    {
        return $this->hasMany(AdventageTranslate::class);
    }

    public function getIconUrlAttribute()
    {
        return $this->icon ? url('storage/' . $this->icon) : null;
    }
}
