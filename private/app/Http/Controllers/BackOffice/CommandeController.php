<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Fournisseur;
use App\Models\Materiel;
use App\Models\User;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index()
    {
        // Récupération des commandes avec le fournisseur et le matériel concerné
        $commandes = Commande::with(['fournisseur', 'materiel', 'user'])->orderBy('date_commande', 'desc')->paginate(15);

        return view('admin.logistique.commandes.index', compact('commandes'));
    }

    public function create()
    {
        $fournisseurs = Fournisseur::all();
        $materiels = Materiel::orderBy('libelle', 'asc')->get();
        $users = User::all();
        
        return view('admin.logistique.commandes.create', compact('fournisseurs', 'materiels', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_commande' => 'required|date',
            'materiel_reference' => 'required|exists:materiels,reference',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'user_id' => 'required|exists:users,id',
        ]);

        Commande::create($validated);

        return redirect()->route('admin.commandes.index')->with('success', 'Commande créée avec succès.');
    }

    public function edit(Commande $commande)
    {
        $fournisseurs = Fournisseur::all();
        $materiels = Materiel::orderBy('libelle', 'asc')->get();
        $users = User::all();
        
        return view('admin.logistique.commandes.edit', compact('commande', 'fournisseurs', 'materiels', 'users'));
    }

    public function update(Request $request, Commande $commande)
    {
        $validated = $request->validate([
            'date_commande' => 'required|date',
            'materiel_reference' => 'required|exists:materiels,reference',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $commande->update($validated);

        return redirect()->route('admin.commandes.index')->with('success', 'Commande mise à jour.');
    }

    public function destroy(Commande $commande)
    {
        $commande->delete();
        return redirect()->route('admin.commandes.index')->with('success', 'Commande supprimée avec succès.');
    }
}
