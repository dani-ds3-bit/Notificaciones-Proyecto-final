<x-guest-layout>
    <div class="mb-4">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Volver al panel
        </a>
    </div>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('Esta es un area segura. Confirma tu contraseña para continuar') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Contraseña')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>
                {{ __('Confirmar') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
