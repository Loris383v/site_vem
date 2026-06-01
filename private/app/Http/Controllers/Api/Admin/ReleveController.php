<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Releve;
use Illuminate\Http\Request;

class ReleveController extends Controller
{
    public function index(Request $request)
    {
        $query = Releve::with(['foreuse.site', 'user', 'mesures.capteur.typeCapteur'])
            ->orderBy('date_releve', 'desc')
            ->orderBy('id', 'desc');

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

        return response()->json($query->paginate(15));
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

        return response()->json($releve->load(['foreuse', 'mesures']), 201);
    }

    public function show(Releve $releve)
    {
        $releve->load(['foreuse.site', 'user', 'mesures.capteur.typeCapteur']);
        return response()->json($releve);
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

        return response()->json($releve->fresh()->load('mesures'));
    }

    public function destroy(Releve $releve)
    {
        $releve->delete();
        return response()->json(['message' => 'Relevé supprimé avec succès.']);
    }
}
