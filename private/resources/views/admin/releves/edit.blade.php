<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Modifier le Relevé  #') }}{{ $releve->id }}
            </h2>
            <a href="{{ route('admin.releves.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">
                Annuler
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.releves.update', $releve) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Date Relevé -->
                            <div>
                                <label for="date_releve" class="block text-sm font-medium text-gray-700">Date du Relevé</label>
                                <input type="date" name="date_releve" id="date_releve" value="{{ old('date_releve', \Carbon\Carbon::parse($releve->date_releve)->toDateString()) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                @error('date_releve')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Profondeur -->
                            <div>
                                <label for="profondeur" class="block text-sm font-medium text-gray-700">Profondeur (en m)</label>
                                <input type="number" step="0.01" name="profondeur" id="profondeur" value="{{ old('profondeur', $releve->profondeur) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                @error('profondeur')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Foreuse -->
                            <div>
                                <label for="foreuse_id" class="block text-sm font-medium text-gray-700">Foreuse / Site</label>
                                <select name="foreuse_id" id="foreuse_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                    <option value="">Sélectionnez une foreuse</option>
                                    @foreach($foreuses as $foreuse)
                                        <option value="{{ $foreuse->id }}" {{ old('foreuse_id', $releve->foreuse_id) == $foreuse->id ? 'selected' : '' }}>
                                            Foreuse #{{ $foreuse->id }} ({{ $foreuse->site->nom_site ?? 'Sans site' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('foreuse_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Opérateur -->
                            <div>
                                <label for="user_id" class="block text-sm font-medium text-gray-700">Opérateur responsable</label>
                                <select name="user_id" id="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                    <option value="">Sélectionnez un opérateur</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id', $releve->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Observations -->
                            <div class="md:col-span-2">
                                <label for="observations" class="block text-sm font-medium text-gray-700">Observations</label>
                                <textarea name="observations" id="observations" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">{{ old('observations', $releve->observations) }}</textarea>
                                @error('observations')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Anomalies -->
                            <div class="md:col-span-2">
                                <label for="anomalies" class="block text-sm font-medium text-gray-700">Anomalies</label>
                                <textarea name="anomalies" id="anomalies" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 text-sm">{{ old('anomalies', $releve->anomalies) }}</textarea>
                                <p class="text-xs text-gray-500 mt-1">Laissez vide si aucune anomalie n'a été constatée.</p>
                                @error('anomalies')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <!-- Données des capteurs -->
                        <div class="mt-8 border-t pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Données des capteurs</h3>
                            <div id="mesures-container" class="space-y-4">
                                <!-- Dynamic rows will be inserted here -->
                            </div>
                            <button type="button" id="add-mesure-btn" class="mt-4 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded text-sm flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Ajouter une mesure
                            </button>
                        </div>

                        <div class="mt-6 flex items-center justify-end">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded text-sm">
                                Mettre à jour le relevé
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        const capteurs = @json($capteurs);
        const existingMesures = @json($releve->mesures);
        const container = document.getElementById('mesures-container');
        const addBtn = document.getElementById('add-mesure-btn');
        let measureIndex = 0;

        function addMeasureRow(mesureData = null) {
            const rowIndex = measureIndex++;
            
            const row = document.createElement('div');
            row.className = 'flex items-end space-x-4 bg-gray-50 p-4 rounded-md border';
            
            let optionsHtml = '<option value="">Sélectionnez un capteur</option>';
            let initialUnit = '-';

            capteurs.forEach(c => {
                const isSelected = mesureData && mesureData.capteur_id == c.id ? 'selected' : '';
                if (isSelected) initialUnit = c.unite_mesure ? c.unite_mesure : '-';
                optionsHtml += `<option value="${c.id}" data-unite="${c.unite_mesure}" ${isSelected}>Capteur #${c.id} - ${c.type_capteur ? c.type_capteur.libelle : 'N/A'}</option>`;
            });

            const valeur = mesureData && mesureData.valeur !== undefined ? mesureData.valeur : '';
            const horodatageInput = mesureData && mesureData.horodatage 
                ? `<input type="hidden" name="mesures[${rowIndex}][horodatage]" value="${mesureData.horodatage}">`
                : '';

            row.innerHTML = `
                ${horodatageInput}
                <div class="flex-1 border-r pr-4 border-gray-200">
                    <label class="block text-sm font-medium text-gray-700">Capteur</label>
                    <select name="mesures[${rowIndex}][capteur_id]" class="capteur-select mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm bg-white" required>
                        ${optionsHtml}
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700">Valeur</label>
                    <div class="mt-1 relative flex items-center max-w-sm">
                        <input type="number" step="0.01" name="mesures[${rowIndex}][valeur]" value="${valeur}" class="block w-full border-gray-300 rounded-l-md shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                        <span class="unite-display inline-flex items-center px-4 py-2 border border-l-0 border-gray-300 bg-gray-100 text-gray-700 mt-0 text-sm min-w-[3.5rem] justify-center rounded-r-md">
                            ${initialUnit}
                        </span>
                    </div>
                </div>
                <div>
                    <button type="button" class="remove-btn bg-red-100 hover:bg-red-200 text-red-700 p-2 rounded-md mb-[2px] transition-colors shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
            `;

            container.appendChild(row);

            const select = row.querySelector('.capteur-select');
            const unitDisplay = row.querySelector('.unite-display');
            const removeBtn = row.querySelector('.remove-btn');

            select.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const unit = selectedOption.getAttribute('data-unite');
                unitDisplay.textContent = unit ? unit : '-';
            });

            removeBtn.addEventListener('click', function() {
                row.remove();
            });
        }

        addBtn.addEventListener('click', () => addMeasureRow());
        
        // Populate existing or add one empty if none
        if (existingMesures && existingMesures.length > 0) {
            existingMesures.forEach(m => addMeasureRow(m));
        } else {
            addMeasureRow();
        }
    </script>
</x-app-layout>
