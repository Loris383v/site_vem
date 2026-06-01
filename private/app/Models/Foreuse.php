<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foreuse extends Model
{
    protected $fillable = ['localisation', 'site_id'];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function releves()
    {
        return $this->hasMany(Releve::class);
    }

    public function capteurs()
    {
        return $this->hasMany(Capteur::class);
    }
}
