<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('projects.show', $project) }}" aria-label="Volver al proyecto" class="p-2 rounded-full text-gray-500 hover:bg-gray-100" title="Volver">
                <x-icon name="arrow-left" class="w-5 h-5" />
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar tarea</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <p class="text-sm text-gray-500 mb-4">Proyecto: {{ $project->name }}</p>

                <form method="POST" action="{{ route('tasks.update', $task) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" value="Nombre" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                            :value="old('name', $task->name)" required minlength="3" maxlength="100" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Descripcion" />
                        <textarea id="description" name="description" rows="3" required minlength="5" maxlength="1000"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $task->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="estimated_hours" value="Horas estimadas" />
                        <x-text-input id="estimated_hours" name="estimated_hours" type="number" step="0.5" min="0.5" max="999"
                            class="mt-1 block w-full" :value="old('estimated_hours', $task->estimated_hours)" required />
                        <x-input-error :messages="$errors->get('estimated_hours')" class="mt-2" />
                    </div>

                    {{-- solo el encargado del proyecto puede cambiar el asignado aqui --}}
                    @if ($project->isOwner(Auth::user()))
                        <div>
                            <x-input-label for="assignee_id" value="Encargado de la tarea" />
                            <select id="assignee_id" name="assignee_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Sin asignar</option>
                                @foreach ($members as $miembro)
                                    <option value="{{ $miembro->id }}" @selected(old('assignee_id', $task->assignee_id) == $miembro->id)>{{ $miembro->username }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('assignee_id')" class="mt-2" />
                        </div>
                    @endif

                    <div class="flex items-center gap-4">
                        <x-primary-button>Guardar cambios</x-primary-button>
                        <a href="{{ route('projects.show', $project) }}" class="text-sm text-gray-600 hover:underline">Cancelar</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
