<x-guest-layout>
    <div class="text-center">
        <p class="text-5xl font-bold text-gray-800">404</p>
        <p class="mt-3 text-gray-600">La pagina que buscas no existe</p>
        <a href="{{ url('/') }}" class="mt-6 inline-flex items-center gap-1.5 text-indigo-600 hover:underline">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Volver al inicio
        </a>
    </div>
</x-guest-layout>
