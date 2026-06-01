<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = ['date_commande', 'materiel_reference', 'fournisseur_id', 'user_id'];

    public function materiel()
    {
        return $this->belongsTo(Materiel::class, 'materiel_reference', 'reference');
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
