<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Suivi des Mouvements de Minerai') }}
            </h2>
            <a href="{{ route('admin.mouvements.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                Ajouter un mouvement
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantité</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Site concerné</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Opérateur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bon de Transport</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($mouvements as $mouvement)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($mouvement->date_mouvement)->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $mouvement->type_entree_sortie == 'Entrée' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $mouvement->type_entree_sortie }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $mouvement->quantite_minerai_concernee }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $mouvement->site->nom_site ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $mouvement->user->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $mouvement->bonTransport ? $mouvement->bonTransport->id : '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('admin.mouvements.edit', $mouvement) }}" class="text-blue-600 hover:text-blue-900 mr-3">Modifier</a>
                                    <form action="{{ route('admin.mouvements.destroy', $mouvement) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce mouvement ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Aucun mouvement enregistré.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $mouvements->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
