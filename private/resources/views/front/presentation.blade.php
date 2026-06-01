@extends('layouts.front')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
        <div class="px-4 py-5 sm:px-6">
            <h2 class="text-2xl leading-6 font-medium text-gray-900">Notre Histoire</h2>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">Créée en 2024 suite à la découverte du Vercorium.</p>
        </div>
        <div class="border-t border-gray-200 px-4 py-5 sm:p-6 text-gray-700 leading-relaxed">
            <p class="mb-4">VEM se situe à l'intersection de plusieurs domaines : exploitation minière, logistique,
                science des matériaux et analyse de données.</p>
            <p>Notre ambition est de bâtir un modèle d'exploitation responsable et fortement appuyé sur les technologies
                numériques.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <h3 class="text-lg font-bold mb-4">L'Équipe Fondatrice</h3>
            <ul class="space-y-3 text-gray-700">
                <li><strong>Jean-Baptiste Maurin</strong> - Ingénieur en géosciences & Directeur Général.</li>
                <li><strong>Dr. Isabelle Morel</strong> - Chercheuse en matériaux (UGA), Spécialiste des alliages
                    innovants.</li>
                <li><strong>Marc Delaunay</strong> - Entrepreneur et expert en logistique opérationnelle.</li>
            </ul>
        </div>
        <div class="bg-white shadow sm:rounded-lg p-6">
            <h3 class="text-lg font-bold mb-4">Nos Implantations</h3>
            <ul class="space-y-3 text-gray-700">
                <li><strong>Siège social (Valence)</strong> : Direction et administration.</li>
                <li><strong>Site pilote (Vercors)</strong> : Forage exploratoire et extraction.</li>
                <li><strong>Laboratoire (Grenoble)</strong> : Recherche scientifique en partenariat avec l'UGA.</li>
            </ul>
        </div>
    </div>
</div>
@endsection