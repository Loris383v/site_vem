<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Gérer votre jeton API') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Générez un jeton API pour utiliser l\'API. La génération d\'un nouveau jeton invalidera l\'ancien.')
            }}
        </p>
    </header>

    @if (session('status') === 'api-token-generated')
    <div class="mt-4 p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50" role="alert">
        <span class="font-medium">Nouveau token généré avec succès !</span> Veuillez le copier maintenant, car il ne
        sera plus affiché par la suite :
        <div class="mt-2 p-2 bg-white border border-green-200 rounded font-mono break-all select-all">
            {{ session('api_token') }}
        </div>
    </div>
    @endif

    @if (session('status') === 'api-tokens-revoked')
    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
        class="text-sm text-gray-600 mt-4">{{ __('Vos jetons ont été révoqués.') }}</p>
    @endif

    <div class="mt-6 flex items-center gap-4">
        <form method="post" action="{{ route('admin.profile.tokens.generate') }}">
            @csrf
            <x-primary-button>{{ __('Générer un nouveau jeton API') }}</x-primary-button>
        </form>

        @if(auth()->user()->tokens()->count() > 0)
        <form method="post" action="{{ route('admin.profile.tokens.revoke') }}">
            @csrf
            @method('delete')
            <x-danger-button>{{ __('Révoquer le jeton actif') }}</x-danger-button>
        </form>
        @endif
    </div>
</section>