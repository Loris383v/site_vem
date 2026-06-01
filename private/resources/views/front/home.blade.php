@extends('layouts.front')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-blue-800 rounded-lg shadow-xl overflow-hidden">
        <div class="px-6 py-12 sm:px-12 sm:py-24 text-center">
            <h1 class="text-4xl font-extrabold text-white tracking-tight sm:text-5xl">
                Vercorium Extraction & Modélisation
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-blue-100">
                Pionniers dans l'extraction et l'analyse du Vercorium, la ressource stratégique de demain pour l'énergie
                et l'aéronautique.
            </p>
            <div class="mt-8 flex justify-center gap-4">
                <a href="{{ route('presentation') }}"
                    class="px-6 py-3 border border-transparent text-base font-medium rounded-md text-blue-800 bg-white hover:bg-gray-50">
                    Découvrir VEM
                </a>
                <a href="{{ route('contact') }}"
                    class="px-6 py-3 border border-white text-base font-medium rounded-md text-white hover:bg-blue-700">
                    Contact
                </a>
            </div>
        </div>
    </div>
</div>
@endsection