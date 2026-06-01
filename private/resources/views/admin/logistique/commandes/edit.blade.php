<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Modifier la Commande #') }}{{ $commande->id }}
            </h2>
            <a href="{{ route('admin.commandes.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">
                Annuler
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.commandes.update', $commande) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Date de Commande -->
                            <div>
                                <label for="date_commande" class="block text-sm font-medium text-gray-700">Date de la commande</label>
                                <input type="date" name="date_commande" id="date_commande" value="{{ old('date_commande', \Carbon\Carbon::parse($commande->date_commande)->toDateString()) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                @error('date_commande')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Matériel Concerné -->
                            <div>
                                <label for="materiel_reference" class="block text-sm font-medium text-gray-700">Matériel commandé</label>
                                <select name="materiel_reference" id="materiel_reference" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                    <option value="">Sélectionnez un article</option>
                                    @foreach($materiels as $materiel)
                                        <option value="{{ $materiel->reference }}" {{ old('materiel_reference', $commande->materiel_reference) == $materiel->reference ? 'selected' : '' }}>
                                            {{ $materiel->reference }} - {{ $materiel->libelle }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('materiel_reference')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Fournisseur -->
                            <div>
                                <label for="fournisseur_id" class="block text-sm font-medium text-gray-700">Fournisseur</label>
                                <select name="fournisseur_id" id="fournisseur_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                    <option value="">Sélectionnez un fournisseur</option>
                                    @foreach($fournisseurs as $fournisseur)
                                        <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id', $commande->fournisseur_id) == $fournisseur->id ? 'selected' : '' }}>
                                            {{ $fournisseur->nom_fournisseur }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('fournisseur_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Utilisateur / Demandeur -->
                            <div>
                                <label for="user_id" class="block text-sm font-medium text-gray-700">Responsable / Demandeur</label>
                                <select name="user_id" id="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                    <option value="">Sélectionnez un responsable</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id', $commande->user_id) == $user->id ? 'selected' : '' }}>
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
                                Mettre à jour la commande
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
