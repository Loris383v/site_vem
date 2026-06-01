<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Modifier le Matériel : ') }}{{ $materiel->libelle }}
            </h2>
            <a href="{{ route('admin.inventaire.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">
                Annuler
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.inventaire.update', $materiel) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Reference -->
                            <div>
                                <label for="reference" class="block text-sm font-medium text-gray-700">Référence Unique</label>
                                <input type="text" name="reference" id="reference" value="{{ $materiel->reference }}" disabled class="mt-1 block w-full border-gray-300 bg-gray-100 rounded-md shadow-sm text-sm" placeholder="Non modifiable">
                                <p class="text-xs text-gray-500 mt-1">La référence d'un matériel ne peut pas être changée une fois créée.</p>
                            </div>

                            <!-- Libellé -->
                            <div>
                                <label for="libelle" class="block text-sm font-medium text-gray-700">Libellé / Nom du matériel</label>
                                <input type="text" name="libelle" id="libelle" value="{{ old('libelle', $materiel->libelle) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                @error('libelle')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Type Matériel -->
                            <div>
                                <label for="type_materiel_id" class="block text-sm font-medium text-gray-700">Type / Catégorie</label>
                                <select name="type_materiel_id" id="type_materiel_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                    <option value="">Sélectionnez un type</option>
                                    @foreach($types as $type)
                                        <option value="{{ $type->id }}" {{ old('type_materiel_id', $materiel->type_materiel_id) == $type->id ? 'selected' : '' }}>
                                            {{ $type->libelle }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type_materiel_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Quantité -->
                            <div>
                                <label for="quantite" class="block text-sm font-medium text-gray-700">Quantité en stock</label>
                                <input type="number" step="1" name="quantite" id="quantite" value="{{ old('quantite', $materiel->quantite) }}" min="0" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                @error('quantite')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <div class="mt-6 flex items-center justify-end">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded text-sm">
                                Mettre à jour le matériel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
