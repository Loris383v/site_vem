<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mouvement;
use Illuminate\Http\Request;

class MouvementController extends Controller
{
    public function index()
    {
        $mouvements = Mouvement::with(['site', 'user', 'bonTransport'])->orderBy('date_mouvement', 'desc')->paginate(15);
        return response()->json($mouvements);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_mouvement' => 'required|date',
            'type_entree_sortie' => 'required|in:entree,sortie',
            'quantite_minerai_concernee' => 'required|numeric|min:0',
            'user_id' => 'required|exists:users,id',
            'site_id' => 'required|exists:sites,id',
        ]);

        $mouvement = Mouvement::create($validated);
        return response()->json($mouvement, 201);
    }

    public function show(Mouvement $mouvement)
    {
        $mouvement->load(['site', 'user', 'bonTransport']);
        return response()->json($mouvement);
    }

    public function update(Request $request, Mouvement $mouvement)
    {
        $validated = $request->validate([
            'date_mouvement' => 'required|date',
            'type_entree_sortie' => 'required|in:entree,sortie',
            'quantite_minerai_concernee' => 'required|numeric|min:0',
            'user_id' => 'required|exists:users,id',
            'site_id' => 'required|exists:sites,id',
        ]);

        $mouvement->update($validated);
        return response()->json($mouvement);
    }

    public function destroy(Mouvement $mouvement)
    {
        $mouvement->delete();
        return response()->json(['message' => 'Mouvement supprimé avec succès.']);
    }
}
