<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\Mouvement;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;

class MouvementController extends Controller
{
    public function index()
    {
        $mouvements = Mouvement::with(['site', 'user', 'bonTransport'])->orderBy('date_mouvement', 'desc')->paginate(15);
        return view('admin.logistique.mouvements.index', compact('mouvements'));
    }

    public function create()
    {
        $sites = Site::all();
        $users = User::all();
        return view('admin.logistique.mouvements.create', compact('sites', 'users'));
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

        Mouvement::create($validated);

        return redirect()->route('admin.mouvements.index')->with('success', 'Mouvement créé avec succès.');
    }

    public function show(Mouvement $mouvement)
    {
        // La vue show n'est pas strictement requise si on a tout dans l'index ou l'édition,
        // on peut rediriger vers l'édition ou index
        return redirect()->route('admin.mouvements.index');
    }

    public function edit(Mouvement $mouvement)
    {
        $sites = Site::all();
        $users = User::all();
        return view('admin.logistique.mouvements.edit', compact('mouvement', 'sites', 'users'));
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

        return redirect()->route('admin.mouvements.index')->with('success', 'Mouvement mis à jour avec succès.');
    }

    public function destroy(Mouvement $mouvement)
    {
        $mouvement->delete();
        return redirect()->route('admin.mouvements.index')->with('success', 'Mouvement supprimé avec succès.');
    }
}
