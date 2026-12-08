<x-guest-layout>
    <div class="mb-4">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Volver a iniciar sesion
        </a>
    </div>

    <div class="mb-4 text-sm text-gray-600">
        {{ __('¿Has olvidado tu contraseña? No hay problema. Solo indicanos tu correo electronico y te enviaremos un enlace para elegir una nueva') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Correo electronico')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Enviar enlace de recuperacion') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
