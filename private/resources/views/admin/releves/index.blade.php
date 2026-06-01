<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Relevés de terrain') }}
            </h2>
            <a href="{{ route('admin.releves.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                Ajouter un relevé
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-4 shadow-sm sm:rounded-lg mb-6">
                <form method="GET" action="{{ route('admin.releves.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date</label>
                        <input type="date" name="date" value="{{ request('date') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Site ID</label>
                        <input type="number" name="site_id" value="{{ request('site_id') }}" placeholder="ID du site" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Opérateur ID</label>
                        <input type="number" name="user_id" value="{{ request('user_id') }}" placeholder="ID opérateur" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Type Capteur ID</label>
                        <input type="number" name="type_capteur_id" value="{{ request('type_capteur_id') }}" placeholder="ID capteur" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                    </div>
                    <div>
                        <button type="submit" class="w-full bg-gray-800 text-white font-bold py-2 px-4 rounded hover:bg-gray-700 text-sm">Filtrer</button>
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Site (Foreuse)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Opérateur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Profondeur</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($releves as $releve)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($releve->date_releve)->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $releve->foreuse->site->nom_site ?? 'N/A' }}
                                    <span class="text-xs text-gray-500">(Foreuse #{{ $releve->foreuse_id }})</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $releve->user->name ?? 'Inconnu' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $releve->profondeur }} m</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('admin.releves.show', $releve) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Consulter</a>
                                    <a href="{{ route('admin.releves.edit', $releve) }}" class="text-blue-600 hover:text-blue-900 mr-3">Modifier</a>
                                    <form action="{{ route('admin.releves.destroy', $releve) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce relevé ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Aucun relevé trouvé avec ces filtres.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $releves->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
