<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VEM - Vercorium Extraction & Modélisation</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-900 bg-gray-50">

    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="font-bold text-xl text-blue-800">
                            VEM
                        </a>
                    </div>
                    <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('home') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">Accueil</a>
                        <a href="{{ route('presentation') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('presentation') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">Présentation</a>
                        <a href="{{ route('actualites') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('actualites') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">Actualités</a>
                        <a href="{{ route('rapports') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('rapports') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">Rapports
                            Environnementaux</a>
                        <a href="{{ route('contact') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('contact') ? 'border-blue-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} text-sm font-medium">Contact</a>
                    </div>
                </div>
                <div class="flex items-center">
                    @auth
                    <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-700 underline">Espace Interne</a>
                    @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">Connexion</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="py-10">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-200 mt-12 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} Vercorium Extraction & Modélisation. Tous droits réservés.
        </div>
    </footer>

</body>

</html>