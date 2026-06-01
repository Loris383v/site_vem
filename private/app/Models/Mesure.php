<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Mesure extends Model
{
    // Laravel ne gère pas nativement les clés composites parfaites.
    // On désactive l'incrémentation pour éviter les bugs lors des save().
    public $incrementing = false;

    protected $fillable = ['capteur_id', 'horodatage', 'valeur', 'releve_id'];

    public function capteur()
    {
        return $this->belongsTo(Capteur::class);
    }

    public function releve()
    {
        return $this->belongsTo(Releve::class);
    }

    // Surcharge pour gérer la clé composite lors des requêtes
    protected function setKeysForSaveQuery($query)
    {
        $query->where('capteur_id', '=', $this->getAttribute('capteur_id'))
            ->where('horodatage', '=', $this->getAttribute('horodatage'));
        return $query;
    }
}
