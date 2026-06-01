<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materiel;
use Illuminate\Http\Request;

class MaterielController extends Controller
{
    public function index()
    {
        $materiels = Materiel::with('typeMateriel')->orderBy('libelle', 'asc')->paginate(15);
        return response()->json($materiels);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference' => 'required|string|max:50|unique:materiels,reference',
            'libelle' => 'required|string|max:255',
            'quantite' => 'required|integer|min:0',
            'type_materiel_id' => 'required|exists:type_materiels,id',
        ]);

        $validated['reference'] = strtoupper($validated['reference']);
        $materiel = Materiel::create($validated);

        return response()->json($materiel, 201);
    }

    public function show(Materiel $materiel)
    {
        $materiel->load('typeMateriel');
        return response()->json($materiel);
    }

    public function update(Request $request, Materiel $materiel)
    {
        $validated = $request->validate([
            'libelle' => 'required|string|max:255',
            'quantite' => 'required|integer|min:0',
            'type_materiel_id' => 'required|exists:type_materiels,id',
        ]);

        $materiel->update($validated);
        return response()->json($materiel);
    }

    public function destroy(Materiel $materiel)
    {
        $materiel->delete();
        return response()->json(['message' => 'Matériel supprimé avec succès.']);
    }
}
