<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Détails du Relevé du ') }} {{ \Carbon\Carbon::parse($releve->date_releve)->format('d/m/Y') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.releves.edit', $releve) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                    Modifier
                </a>
                <form action="{{ route('admin.releves.destroy', $releve) }}" method="POST" class="inline-block"
                    onsubmit="return confirm('Vraiment supprimer ce relevé ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
                        Supprimer
                    </button>
                </form>
                <a href="{{ route('admin.releves.index') }}"
                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">
                    Retour à la liste
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold border-b pb-2 mb-4">Informations Générales</h3>
                <ul class="space-y-3">
                    <li><strong>Opérateur :</strong> {{ $releve->user->name ?? 'Non spécifié' }}</li>
                    <li><strong>Site :</strong> {{ $releve->foreuse->site->nom_site ?? 'N/A' }}</li>
                    <li><strong>Foreuse ID :</strong> {{ $releve->foreuse_id }}</li>
                    <li><strong>Profondeur atteinte :</strong> {{ $releve->profondeur ? $releve->profondeur . ' m' :
                        'Non précisée' }}</li>
                </ul>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold border-b pb-2 mb-4">Remarques Terrain</h3>
                <div class="mb-4">
                    <strong class="block text-gray-700">Observations :</strong>
                    <p class="mt-1 p-3 bg-gray-50 rounded border">{{ $releve->observations ?: 'Aucune observation
                        enregistrée.' }}</p>
                </div>
                <div>
                    <strong class="block text-gray-700">Anomalies détectées :</strong>
                    <p
                        class="mt-1 p-3 {{ $releve->anomalies ? 'bg-red-50 text-red-700 border-red-200' : 'bg-gray-50' }} rounded border">
                        {{ $releve->anomalies ?: 'Aucune anomalie signalée.' }}
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 md:col-span-2">
                <h3 class="text-lg font-bold border-b pb-2 mb-4">Données des capteurs</h3>

                @if($releve->mesures->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Horodatage
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Capteur</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valeur
                                    mesurée</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($releve->mesures as $mesure)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $mesure->horodatage }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $mesure->capteur->id }} <span
                                        class="text-xs text-gray-500">({{ $mesure->capteur->modele }})</span></td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $mesure->capteur->typeCapteur->libelle ??
                                    'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-bold">
                                    {{ $mesure->valeur }} {{ $mesure->capteur->unite_mesure }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-gray-500 italic text-center py-4">Aucune mesure de capteur associée à ce relevé.</p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>