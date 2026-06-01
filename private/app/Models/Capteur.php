<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capteur extends Model
{
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id', 'modele', 'localisation', 'unite_mesure', 'date_mise_service', 'seuil_min', 'seuil_max', 'fabricant_id', 'type_capteur_id', 'foreuse_id'];

    public function foreuse()
    {
        return $this->belongsTo(Foreuse::class);
    }

    public function fabricant()
    {
        return $this->belongsTo(Fabricant::class);
    }

    public function typeCapteur()
    {
        return $this->belongsTo(TypeCapteur::class);
    }
}
