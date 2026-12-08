<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm rounded-lg p-6">
                <p class="text-gray-900">Hola {{ Auth::user()->name }}, iniciaste sesion con exito</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">

                {{-- Mis proyectos --}}
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-gray-800">Mis proyectos ({{ $projects->count() }})</h3>
                        <a href="{{ route('projects.create') }}" class="text-sm text-indigo-600 hover:underline">+ Nuevo proyecto</a>
                    </div>

                    @forelse ($projects->take(5) as $project)
                        <a href="{{ route('projects.show', $project) }}" class="flex justify-between items-center py-2 border-b hover:bg-gray-50">
                            <span>{{ $project->name }}</span>
                            <x-status-badge :status="$project->status" />
                        </a>
                    @empty
                        <p class="text-sm text-gray-500">Aun no tienes proyectos</p>
                    @endforelse
                </div>

                {{-- Mis tareas pendientes --}}
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Mis tareas pendientes ({{ $tasks->count() }})</h3>

                    @forelse ($tasks as $task)
                        <a href="{{ route('projects.show', $task->project) }}" class="flex justify-between items-center py-2 border-b hover:bg-gray-50">
                            <span>
                                {{ $task->name }}
                                <span class="block text-xs text-gray-500">{{ $task->project->name }}</span>
                            </span>
                            <x-status-badge :status="$task->status" />
                        </a>
                    @empty
                        <p class="text-sm text-gray-500">No tienes tareas pendientes</p>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
