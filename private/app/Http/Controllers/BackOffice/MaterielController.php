<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\Materiel;
use App\Models\TypeMateriel;
use Illuminate\Http\Request;

class MaterielController extends Controller
{
    public function index()
    {
        $materiels = Materiel::with('typeMateriel')->orderBy('libelle', 'asc')->paginate(15);
        return view('admin.logistique.inventaire.index', compact('materiels'));
    }

    public function create()
    {
        $types = TypeMateriel::all();
        return view('admin.logistique.inventaire.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference' => 'required|string|max:50|unique:materiels,reference',
            'libelle' => 'required|string|max:255',
            'quantite' => 'required|integer|min:0',
            'type_materiel_id' => 'required|exists:type_materiels,id',
        ]);

        strtoupper($validated['reference']);

        Materiel::create($validated);

        return redirect()->route('admin.inventaire.index')->with('success', 'Matériel ajouté avec succès.');
    }

    public function edit(Materiel $materiel)
    {
        $types = TypeMateriel::all();
        return view('admin.logistique.inventaire.edit', compact('materiel', 'types'));
    }

    public function update(Request $request, Materiel $materiel)
    {
        $validated = $request->validate([
            'libelle' => 'required|string|max:255',
            'quantite' => 'required|integer|min:0',
            'type_materiel_id' => 'required|exists:type_materiels,id',
        ]);

        $materiel->update($validated);

        return redirect()->route('admin.inventaire.index')->with('success', 'Matériel mis à jour avec succès.');
    }

    public function destroy(Materiel $materiel)
    {
        $materiel->delete();
        return redirect()->route('admin.inventaire.index')->with('success', 'Matériel supprimé avec succès.');
    }
}
