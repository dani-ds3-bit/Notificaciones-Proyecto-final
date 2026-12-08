<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('projects.show', $project) }}" aria-label="Volver al proyecto" class="p-2 rounded-full text-gray-500 hover:bg-gray-100" title="Volver">
                <x-icon name="arrow-left" class="w-5 h-5" />
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar proyecto</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm rounded-xl p-6">
                <form method="POST" action="{{ route('projects.update', $project) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" value="Nombre del proyecto" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                            :value="old('name', $project->name)" required minlength="3" maxlength="100" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Descripcion" />
                        <textarea id="description" name="description" rows="4" required minlength="10" maxlength="1000"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $project->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="status" value="Estado" />
                        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            @foreach (\App\Models\Project::STATUSES as $valor => $texto)
                                <option value="{{ $valor }}" @selected(old('status', $project->status) == $valor)>{{ $texto }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        <p class="mt-2 text-xs text-gray-500">Solo se puede finalizar cuando todas las tareas esten finalizadas</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500">
                            <x-icon name="check" class="w-4 h-4" />
                            Guardar cambios
                        </button>
                        <a href="{{ route('projects.show', $project) }}" class="text-sm text-gray-600 hover:underline">Cancelar</a>
                    </div>
                </form>
            </div>

            @can('delete', $project)
                <div class="bg-white shadow-sm rounded-xl p-6 border border-red-100">
                    <div class="flex items-start gap-3">
                        <x-icon name="warning" class="w-6 h-6 text-red-500 shrink-0" />
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900">Eliminar proyecto</h3>
                            <p class="mt-1 text-sm text-gray-500">Se borran tambien sus tareas, su equipo y su historial</p>
                        </div>
                        <form method="POST" action="{{ route('projects.destroy', $project) }}"
                              onsubmit="return confirm('¿Seguro que quieres eliminar el proyecto y todas sus tareas?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-md border border-red-300 text-red-600 text-sm hover:bg-red-50">
                                <x-icon name="trash" class="w-4 h-4" />
                                Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            @endcan
        </div>
    </div>
</x-app-layout>
