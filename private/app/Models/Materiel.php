<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    protected $table = 'materiels';
    protected $primaryKey = 'reference';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['reference', 'libelle', 'quantite', 'type_materiel_id'];

    public function typeMateriel()
    {
        return $this->belongsTo(TypeMateriel::class);
    }
}
