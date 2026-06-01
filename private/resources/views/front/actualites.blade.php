@extends('layouts.front')

@section('content')
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-8 border-b pb-4">
            <h2 class="text-3xl font-bold text-gray-900">Actualités & Communiqués</h2>
            <p class="mt-2 text-gray-600">Suivez les dernières avancées de Vercorium Extraction & Modélisation.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col">
                <div class="p-6 flex-1">
                    <p class="text-sm text-blue-600 font-semibold mb-2">15 Mars 2025</p>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Arrivée de notre nouveau responsable IT</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        VEM a le plaisir d'accueillir Thomas Vidal au poste de Responsable IT & Sécurité. Il aura pour mission de structurer notre système d'information inter-sites.
                    </p>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t mt-auto">
                    <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lire la suite &rarr;</a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col">
                <div class="p-6 flex-1">
                    <p class="text-sm text-blue-600 font-semibold mb-2">12 Janvier 2025</p>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Installation de la foreuse pilote</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Une étape cruciale vient d'être franchie avec l'installation de notre première foreuse expérimentale sur le site du Vercors, équipée de capteurs IoT de pointe.
                    </p>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t mt-auto">
                    <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lire la suite &rarr;</a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col">
                <div class="p-6 flex-1">
                    <p class="text-sm text-blue-600 font-semibold mb-2">Septembre 2024</p>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Partenariat majeur avec l'UGA</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        Signature officielle de notre partenariat de recherche avec l'Université Grenoble Alpes pour la modélisation et l'étude des propriétés du vercorium.
                    </p>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t mt-auto">
                    <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lire la suite &rarr;</a>
                </div>
            </div>

        </div>
    </div>
@endsection
