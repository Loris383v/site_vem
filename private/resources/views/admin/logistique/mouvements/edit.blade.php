<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Modifier le Mouvement #') }}{{ $mouvement->id }}
            </h2>
            <a href="{{ route('admin.mouvements.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">
                Annuler
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.mouvements.update', $mouvement) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Date Mouvement -->
                            <div>
                                <label for="date_mouvement" class="block text-sm font-medium text-gray-700">Date du Mouvement</label>
                                <input type="date" name="date_mouvement" id="date_mouvement" value="{{ old('date_mouvement', \Carbon\Carbon::parse($mouvement->date_mouvement)->toDateString()) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                @error('date_mouvement')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Type de mouvement</label>
                                <select name="type_entree_sortie" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                    <option value="entree" {{ old('type_entree_sortie', strtolower($mouvement->type_entree_sortie)) == 'entree' ? 'selected' : '' }}>Entrée</option>
                                    <option value="sortie" {{ old('type_entree_sortie', strtolower($mouvement->type_entree_sortie)) == 'sortie' ? 'selected' : '' }}>Sortie</option>
                                </select>
                                @error('type_entree_sortie')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Quantité -->
                            <div>
                                <label for="quantite_minerai_concernee" class="block text-sm font-medium text-gray-700">Quantité de minerai (en tonnes)</label>
                                <input type="number" step="0.01" name="quantite_minerai_concernee" id="quantite_minerai_concernee" value="{{ old('quantite_minerai_concernee', $mouvement->quantite_minerai_concernee) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                @error('quantite_minerai_concernee')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Site -->
                            <div>
                                <label for="site_id" class="block text-sm font-medium text-gray-700">Site rattaché</label>
                                <select name="site_id" id="site_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                    <option value="">Sélectionnez un site</option>
                                    @foreach($sites as $site)
                                        <option value="{{ $site->id }}" {{ old('site_id', $mouvement->site_id) == $site->id ? 'selected' : '' }}>
                                            {{ $site->nom_site }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('site_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Utilisateur -->
                            <div>
                                <label for="user_id" class="block text-sm font-medium text-gray-700">Responsable / Utilisateur</label>
                                <select name="user_id" id="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                    <option value="">Sélectionnez un responsable</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id', $mouvement->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <div class="mt-6 flex items-center justify-end">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded text-sm">
                                Mettre à jour le mouvement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
