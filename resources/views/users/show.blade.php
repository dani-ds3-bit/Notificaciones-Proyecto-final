<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('users.index') }}" aria-label="Volver a usuarios" class="p-2 rounded-full text-gray-500 hover:bg-gray-100" title="Volver">
                <x-icon name="arrow-left" class="w-5 h-5" />
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $user->name }} {{ $user->last_name }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6 space-y-2">

                <p><strong>Usuario:</strong> {{ $user->username }}</p>
                <p><strong>Correo:</strong> {{ $user->email }}</p>
                <p><strong>Telefono:</strong> {{ $user->phone }}</p>
                <p><strong>Registrado el:</strong> {{ $user->created_at->format('d/m/Y') }}</p>

                <div class="pt-4">
                    <a href="{{ route('users.index') }}" class="inline-flex items-center px-5 py-2 rounded-md bg-indigo-600 text-white text-sm font-semibold shadow-sm hover:bg-indigo-500">
                        Volver
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
