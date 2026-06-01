<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    protected $fillable = ['nom_site', 'localisation', 'quantite_minerai_en_stock'];

    public function foreuses()
    {
        return $this->hasMany(Foreuse::class);
    }

    public function mouvements()
    {
        return $this->hasMany(Mouvement::class);
    }
}
