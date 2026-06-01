<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::with(['fournisseur', 'materiel', 'user'])->orderBy('date_commande', 'desc')->paginate(15);
        return response()->json($commandes);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_commande' => 'required|date',
            'materiel_reference' => 'required|exists:materiels,reference',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $commande = Commande::create($validated);
        return response()->json($commande, 201);
    }

    public function show(Commande $commande)
    {
        $commande->load(['fournisseur', 'materiel', 'user']);
        return response()->json($commande);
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
        return response()->json($commande);
    }

    public function destroy(Commande $commande)
    {
        $commande->delete();
        return response()->json(['message' => 'Commande supprimée avec succès.']);
    }
}
