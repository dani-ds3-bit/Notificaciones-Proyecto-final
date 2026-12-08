<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mis proyectos</h2>
            <a href="{{ route('projects.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500">
                <x-icon name="plus" class="w-4 h-4" />

                
                Nuevo proyecto
                
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($projects->isEmpty())
                <div class="bg-white shadow-sm rounded-xl p-10 text-center text-gray-500">
                    <x-icon name="folder" class="w-10 h-10 mx-auto text-gray-300" />
                    <p class="mt-3">Aun no tienes proyectos</p>
                    <p class="text-sm">Crea uno o espera a que te agreguen como colaborador</p>
                </div>
            @endif

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    @php
                        $total = $project->tasks()->count();
                        $hechas = $project->tasks()->where('status', 'finalizado')->count();
                        $pct = $total > 0 ? round($hechas * 100 / $total) : 0;
                    @endphp

                    <a href="{{ route('projects.show', $project) }}" class="block min-w-0 bg-white shadow-sm rounded-xl p-5 hover:shadow-md transition">
                        <div class="flex justify-between items-start gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <x-icon name="folder" class="w-5 h-5 text-indigo-500 shrink-0" />
                                <h3 class="font-semibold text-gray-900 truncate">{{ $project->name }}</h3>
                            </div>
                            <x-status-badge :status="$project->status" class="shrink-0" />
                        </div>

                        <p class="mt-2 text-sm text-gray-500 line-clamp-2">{{ $project->description }}</p>

                        <div class="mt-4 w-full h-1.5 bg-gray-200 rounded-full">
                            <div class="h-1.5 bg-indigo-600 rounded-full" style="width: {{ $pct }}%"></div>
                        </div>

                        <div class="mt-3 flex justify-between text-xs text-gray-500">
                            <span class="inline-flex items-center gap-1">
                                <x-icon name="user" class="w-3.5 h-3.5" />
                                {{ $project->owner->username }}
                                @if ($project->isOwner(Auth::user()))
                                    <span class="text-indigo-600">(tu)</span>
                                @endif
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <x-icon name="list" class="w-3.5 h-3.5" />
                                {{ $hechas }}/{{ $total }} tareas
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
