<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $fillable = ['nom_fournisseur', 'adresse', 'ville', 'code_postal', 'telephone', 'email'];
}
