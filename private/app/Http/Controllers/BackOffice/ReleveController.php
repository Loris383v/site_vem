<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Models\Releve;
use Illuminate\Http\Request;

class ReleveController extends Controller
{
    public function index(Request $request)
    {
        // On charge les relations pour éviter le problème N+1
        $query = Releve::with(['foreuse.site', 'user', 'mesures.capteur.typeCapteur']);

        // Logique de filtrage demandée par le cahier des charges
        if ($request->filled('date')) {
            $query->whereDate('date_releve', $request->date);
        }

        if ($request->filled('site_id')) {
            $query->whereHas('foreuse', function($q) use ($request) {
                $q->where('site_id', $request->site_id);
            });
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('type_capteur_id')) {
            $query->whereHas('mesures.capteur', function($q) use ($request) {
                $q->where('type_capteur_id', $request->type_capteur_id);
            });
        }

        $releves = $query->paginate(15);

        return view('admin.releves.index', compact('releves'));
    }

    public function create()
    {
        $foreuses = \App\Models\Foreuse::with('site')->get();
        $users = \App\Models\User::all();
        $capteurs = \App\Models\Capteur::with('typeCapteur')->get();
        return view('admin.releves.create', compact('foreuses', 'users', 'capteurs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_releve' => 'required|date',
            'profondeur' => 'required|numeric|min:0',
            'observations' => 'nullable|string',
            'anomalies' => 'nullable|string',
            'foreuse_id' => 'required|exists:foreuses,id',
            'user_id' => 'required|exists:users,id',
            'mesures' => 'nullable|array',
            'mesures.*.capteur_id' => 'required_with:mesures|exists:capteurs,id',
            'mesures.*.valeur' => 'required_with:mesures|numeric',
        ]);

        $releve = Releve::create($validated);

        if ($request->has('mesures')) {
            foreach ($request->mesures as $mesureData) {
                if (isset($mesureData['capteur_id']) && isset($mesureData['valeur'])) {
                    \App\Models\Mesure::create([
                        'releve_id' => $releve->id,
                        'capteur_id' => $mesureData['capteur_id'],
                        'valeur' => $mesureData['valeur'],
                        'horodatage' => now(),
                    ]);
                }
            }
        }

        return redirect()->route('admin.releves.index')->with('success', 'Relevé créé avec succès.');
    }

    public function show(Releve $releve)
    {
        // Chargement des détails pour la vue unique
        $releve->load(['foreuse.site', 'user', 'mesures.capteur.typeCapteur']);

        return view('admin.releves.show', compact('releve'));
    }

    public function edit(Releve $releve)
    {
        $foreuses = \App\Models\Foreuse::with('site')->get();
        $users = \App\Models\User::all();
        $capteurs = \App\Models\Capteur::with('typeCapteur')->get();
        $releve->load('mesures.capteur');
        return view('admin.releves.edit', compact('releve', 'foreuses', 'users', 'capteurs'));
    }

    public function update(Request $request, Releve $releve)
    {
        $validated = $request->validate([
            'date_releve' => 'required|date',
            'profondeur' => 'required|numeric|min:0',
            'observations' => 'nullable|string',
            'anomalies' => 'nullable|string',
            'foreuse_id' => 'required|exists:foreuses,id',
            'user_id' => 'required|exists:users,id',
            'mesures' => 'nullable|array',
            'mesures.*.capteur_id' => 'required_with:mesures|exists:capteurs,id',
            'mesures.*.valeur' => 'required_with:mesures|numeric',
            'mesures.*.horodatage' => 'nullable|date',
        ]);

        $releve->update($validated);

        \App\Models\Mesure::where('releve_id', $releve->id)->delete();
        if ($request->has('mesures')) {
            foreach ($request->mesures as $mesureData) {
                if (isset($mesureData['capteur_id']) && isset($mesureData['valeur'])) {
                    \App\Models\Mesure::create([
                        'releve_id' => $releve->id,
                        'capteur_id' => $mesureData['capteur_id'],
                        'valeur' => $mesureData['valeur'],
                        'horodatage' => $mesureData['horodatage'] ?? now(),
                    ]);
                }
            }
        }

        return redirect()->route('admin.releves.index')->with('success', 'Relevé mis à jour avec succès.');
    }

    public function destroy(Releve $releve)
    {
        $releve->delete();
        return redirect()->route('admin.releves.index')->with('success', 'Relevé supprimé avec succès.');
    }
}
