@extends('layouts.front')

@section('content')
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">Rapports Environnementaux</h2>

        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <ul role="list" class="divide-y divide-gray-200">
                <li>
                    <div class="px-4 py-4 sm:px-6 flex justify-between items-center">
                        <div>
                            <p class="text-sm font-medium text-blue-600 truncate">Rapport Trimestriel T1 - 2025</p>
                            <p class="text-sm text-gray-500 mt-1">Impact des forages et analyse des sols.</p>
                        </div>
                        <div>
                            <a href="#" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200">
                                Télécharger (PDF)
                            </a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="px-4 py-4 sm:px-6 flex justify-between items-center">
                        <div>
                            <p class="text-sm font-medium text-blue-600 truncate">Bilan Mensuel - Février 2025</p>
                            <p class="text-sm text-gray-500 mt-1">Suivi de la consommation d'eau et relevés de vibrations.</p>
                        </div>
                        <div>
                            <a href="#" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200">
                                Télécharger (PDF)
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
@endsection
