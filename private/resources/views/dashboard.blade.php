<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord VEM') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    Bienvenue sur l'espace de gestion interne de Vercorium Extraction & Modélisation.
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">Ressources Humaines</h3>
                    <p class="mb-4 text-sm text-gray-600">Gérer les accès, les profils et les rôles du personnel et des partenaires.</p>
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        Gérer les utilisateurs
                    </a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">Exploitation Vercors</h3>
                    <p class="mb-4 text-sm text-gray-600">Consulter les relevés de forage, les capteurs et les anomalies terrain.</p>
                    <a href="{{ route('admin.releves.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500">
                        Voir les relevés
                    </a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">Service Logistique</h3>
                    <p class="mb-4 text-sm text-gray-600">Suivi des mouvements de minerai, inventaire matériel et commandes.</p>
                    <a href="{{ route('admin.mouvements.index') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 mb-2 w-full justify-center">
                        Mouvements Minerai
                    </a>
                    <a href="{{ route('admin.inventaire.index') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 w-full justify-center">
                        Inventaire & Commandes
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
