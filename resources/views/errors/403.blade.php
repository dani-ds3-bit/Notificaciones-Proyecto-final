{{-- cuando alguien intenta entrar a un proyecto donde no es miembro --}}
<x-guest-layout>
    <div class="text-center">
        <p class="text-5xl font-bold text-gray-800">403</p>
        <p class="mt-3 text-gray-600">No tienes permiso para ver esta pagina</p>
        <a href="{{ url('/dashboard') }}" class="mt-6 inline-flex items-center gap-1.5 text-indigo-600 hover:underline">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Volver al panel
        </a>
    </div>
</x-guest-layout>
