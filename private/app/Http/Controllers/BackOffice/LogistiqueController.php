<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\Mouvement;
use App\Models\Materiel;
use App\Models\Commande;
use Illuminate\Http\Request;

class LogistiqueController extends Controller
{
    public function mouvements()
    {
        // Récupération des mouvements avec le site, l'utilisateur et l'éventuel bon de transport
        $mouvements = Mouvement::with(['site', 'user', 'bonTransport'])->orderBy('date_mouvement', 'desc')->paginate(15);

        return view('admin.logistique.mouvements', compact('mouvements'));
    }

    public function inventaire()
    {
        // Récupération de l'inventaire avec le type de matériel
        $materiels = Materiel::with('typeMateriel')->orderBy('libelle', 'asc')->paginate(15);

        return view('admin.logistique.inventaire', compact('materiels'));
    }

    public function commandes()
    {
        // Récupération des commandes avec le fournisseur et le matériel concerné
        $commandes = Commande::with(['fournisseur', 'materiel', 'user'])->orderBy('date_commande', 'desc')->paginate(15);

        return view('admin.logistique.commandes', compact('commandes'));
    }
}
