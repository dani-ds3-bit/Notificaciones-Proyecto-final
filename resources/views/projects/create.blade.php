<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('projects.index') }}" aria-label="Volver a proyectos" class="p-2 rounded-full text-gray-500 hover:bg-gray-100" title="Volver">
                <x-icon name="arrow-left" class="w-5 h-5" />
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nuevo proyecto</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                {{-- status y encargado se asignan en el controlador --}}
                <form method="POST" action="{{ route('projects.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label for="name" value="Nombre del proyecto" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                            :value="old('name')" required minlength="3" maxlength="100" autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Descripcion" />
                        <textarea id="description" name="description" rows="4" required minlength="10" maxlength="1000"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <p class="text-sm text-gray-500">El proyecto se crea como Agendado y tu quedas como encargado</p>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Crear proyecto</x-primary-button>
                        <a href="{{ route('projects.index') }}" class="text-sm text-gray-600 hover:underline">Cancelar</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
