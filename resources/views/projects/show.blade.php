@php
    $yo = Auth::user();
    $soyJefe = $project->isOwner($yo);
    $miembros = $project->members();
    $abierto = ! $project->isFinished();

    $totalTareas = $project->tasks->count();
    $finalizadas = $project->tasks->where('status', 'finalizado')->count();
    $porcentaje = $totalTareas > 0 ? round($finalizadas * 100 / $totalTareas) : 0;
    $horasPlan = $project->tasks->sum('estimated_hours');
    $horasReales = $project->tasks->whereNotNull('actual_hours')->sum('actual_hours');

    $erroresTarea = $errors->hasAny(['name', 'description', 'estimated_hours', 'assignee_id']);
    $horas = fn ($n) => rtrim(rtrim(number_format((float) $n, 2), '0'), '.');
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('projects.index') }}" aria-label="Volver a proyectos" class="p-2 rounded-full text-gray-500 hover:bg-gray-100" title="Volver">
                    <x-icon name="arrow-left" class="w-5 h-5" />
                </a>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">{{ $project->name }}</h2>
                <x-status-badge :status="$project->status" />
            </div>

            <div class="flex gap-2">
                <a href="{{ route('projects.history', $project) }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-50">
                    <x-icon name="clock" class="w-4 h-4" />
                    Historial
                </a>

                @can('update', $project)
                    <a href="{{ route('projects.edit', $project) }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm rounded-md border border-gray-300 bg-white text-gray-700 hover:bg-gray-50">
                        <x-icon name="pencil" class="w-4 h-4" />
                        Editar
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if ($errors->any() && ! $erroresTarea)
                <div class="p-3 rounded-md bg-red-100 text-red-800 text-sm">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">

                <div class="bg-white shadow-sm rounded-xl p-6 lg:col-span-2">
                    <div class="grid gap-6 md:grid-cols-5">
                        <div class="md:col-span-3 space-y-4">
                            <p class="text-gray-800 text-lg">{{ $project->description }}</p>

                            <p class="text-sm text-gray-500">
                                Encargado: <span class="font-semibold text-gray-800">{{ $project->owner->fullName() }}</span>
                            </p>

                            <div>
                                <div class="flex justify-between text-sm text-gray-600 mb-2">
                                    <span>{{ $finalizadas }} de {{ $totalTareas }} tareas completadas</span>
                                    <span>{{ $porcentaje }}%</span>
                                </div>
                                <div class="w-full h-2 bg-gray-200 rounded-full">
                                    <div class="h-2 bg-indigo-600 rounded-full" style="width: {{ max($porcentaje, 2) }}%"></div>
                                </div>

                                @if ($soyJefe && $abierto && $totalTareas > 0 && $project->canBeFinished())
                                    <p class="mt-2 flex items-center gap-1 text-sm text-green-700">
                                        <x-icon name="check-circle" class="w-4 h-4" />
                                        Listo para finalizar desde Editar
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="md:col-span-2 grid grid-cols-2 gap-3 content-center">
                            <div class="p-4 rounded-lg bg-gray-50">
                                <p class="text-xs text-gray-500">Horas estimadas</p>
                                <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $horas($horasPlan) }} h</p>
                            </div>
                            <div class="p-4 rounded-lg bg-gray-50">
                                <p class="text-xs text-gray-500">Horas reales</p>
                                <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $horas($horasReales) }} h</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow-sm rounded-xl p-6" x-data="{ agregar: {{ $errors->has('user_id') ? 'true' : 'false' }} }">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-gray-800 text-lg">Equipo</h3>

                        @can('manageMembers', $project)
                            @if ($availableUsers->isNotEmpty())
                                <button type="button" @click="agregar = !agregar" class="p-2 rounded-full text-gray-500 hover:bg-gray-100 hover:text-indigo-600" title="Agregar colaborador">
                                    <x-icon name="user-plus" class="w-5 h-5" />
                                </button>
                            @endif
                        @endcan
                    </div>

                    @can('manageMembers', $project)
                        <form method="POST" action="{{ route('projects.members.store', $project) }}" x-show="agregar" style="display: none;" class="mb-4 flex gap-2">
                            @csrf
                            <select name="user_id" required class="flex-1 text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Elegir usuario</option>
                                @foreach ($availableUsers as $usuario)
                                    <option value="{{ $usuario->id }}">{{ $usuario->username }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="p-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-500" title="Agregar">
                                <x-icon name="check" class="w-5 h-5" />
                            </button>
                        </form>
                    @endcan

                    <ul class="divide-y">
                        <li class="flex items-center gap-3 py-3">
                            <span class="w-9 h-9 rounded-full bg-indigo-50 text-indigo-700 flex items-center justify-center font-semibold">
                                {{ strtoupper(mb_substr($project->owner->username, 0, 1)) }}
                            </span>
                            <span class="flex-1 text-gray-800">{{ $project->owner->username }}</span>
                            <span class="text-xs text-indigo-600">Encargado</span>
                        </li>

                        @foreach ($project->collaborators as $colaborador)
                            <li class="flex items-center gap-3 py-3">
                                <span class="w-9 h-9 rounded-full bg-gray-100 text-gray-700 flex items-center justify-center font-semibold">
                                    {{ strtoupper(mb_substr($colaborador->username, 0, 1)) }}
                                </span>
                                <span class="flex-1 text-gray-800">{{ $colaborador->username }}</span>

                                @can('manageMembers', $project)
                                    <form method="POST" action="{{ route('projects.members.destroy', [$project, $colaborador]) }}"
                                          onsubmit="return confirm('¿Quitar a este colaborador del proyecto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 rounded-full text-gray-400 hover:bg-red-50 hover:text-red-600" title="Quitar">
                                            <x-icon name="x" class="w-4 h-4" />
                                        </button>
                                    </form>
                                @endcan
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div>
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-semibold text-gray-800">
                        Tareas <span class="text-gray-400 font-normal">({{ $totalTareas }})</span>
                    </h3>

                    @if ($abierto)
                        <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'nueva-tarea')"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500">
                            <x-icon name="plus" class="w-4 h-4" />
                            Nueva tarea
                        </button>
                    @endif
                </div>

                <div class="space-y-3">
                    @forelse ($project->tasks as $task)
                        @php $dif = $task->hoursDifference(); @endphp

                        <div class="bg-white shadow-sm rounded-xl" x-data="{ abierto: false }">
                            <button type="button" @click="abierto = !abierto" class="w-full flex items-center gap-4 p-5 text-left">
                                @if ($task->isFinished())
                                    <x-icon name="check-circle" class="w-6 h-6 text-green-600 shrink-0" />
                                @else
                                    <x-icon name="circle" class="w-6 h-6 text-gray-300 shrink-0" />
                                @endif

                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-gray-900 sm:truncate">{{ $task->name }}</p>
                                    <p class="text-sm text-gray-500 truncate">{{ $task->description }}</p>
                                    <div class="mt-1 flex flex-wrap items-center gap-4 text-xs text-gray-500">
                                        <span class="inline-flex items-center gap-1">
                                            <x-icon name="user" class="w-3.5 h-3.5" />
                                            {{ $task->assignee ? $task->assignee->username : 'Sin asignar' }}
                                        </span>
                                        <span class="inline-flex items-center gap-1">
                                            <x-icon name="clock" class="w-3.5 h-3.5" />
                                            {{ $horas($task->estimated_hours) }} h
                                            @if ($dif !== null)
                                                · {{ $horas($task->actual_hours) }} h reales
                                                <span class="{{ $dif > 0 ? 'text-red-600' : 'text-green-600' }}">({{ $dif > 0 ? '+' : '' }}{{ $horas($dif) }} h)</span>
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <x-status-badge :status="$task->status" class="shrink-0" />
                                <x-icon name="chevron-down" class="w-4 h-4 text-gray-400 shrink-0 transition" x-bind:class="abierto ? 'rotate-180' : ''" />
                            </button>

                            <div x-show="abierto" style="display: none;" class="border-t px-5 py-4">
                                @if ($abierto)
                                    <div class="flex flex-wrap items-end gap-6">

                                        <form method="POST" action="{{ route('tasks.status', $task) }}" x-data="{ estado: '{{ $task->status }}' }" class="flex flex-wrap items-end gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <div>
                                                <label class="block text-xs text-gray-500 mb-1">Estado</label>
                                                <select name="status" x-model="estado" class="text-sm border-gray-300 rounded-md shadow-sm">
                                                    @foreach (\App\Models\Task::STATUSES as $valor => $texto)
                                                        @if ($valor != 'finalizado' || $soyJefe)
                                                            <option value="{{ $valor }}" @selected($task->status == $valor)>{{ $texto }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div x-show="estado === 'finalizado'" style="display: none;">
                                                <label class="block text-xs text-gray-500 mb-1">Horas reales</label>
                                                <input type="number" name="actual_hours" step="0.1" min="0.1" max="999"
                                                       x-bind:required="estado === 'finalizado'"
                                                       class="w-24 text-sm border-gray-300 rounded-md shadow-sm">
                                            </div>
                                            <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 text-sm rounded-md bg-indigo-600 text-white hover:bg-indigo-500">
                                                <x-icon name="refresh" class="w-4 h-4" />
                                                Cambiar
                                            </button>
                                        </form>

                                        @if ($soyJefe)
                                            <form method="POST" action="{{ route('tasks.assign', $task) }}" class="flex items-end gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <div>
                                                    <label class="block text-xs text-gray-500 mb-1">Asignar a</label>
                                                    <select name="assignee_id" class="text-sm border-gray-300 rounded-md shadow-sm">
                                                        <option value="">Sin asignar</option>
                                                        @foreach ($miembros as $miembro)
                                                            <option value="{{ $miembro->id }}" @selected($task->assignee_id == $miembro->id)>{{ $miembro->username }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 text-sm rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">
                                                    <x-icon name="user-plus" class="w-4 h-4" />
                                                    Asignar
                                                </button>
                                            </form>
                                        @elseif (! $task->assignee_id)
                                            <form method="POST" action="{{ route('tasks.assign', $task) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="assignee_id" value="{{ $yo->id }}">
                                                <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 text-sm rounded-md border border-indigo-300 text-indigo-700 hover:bg-indigo-50">
                                                    <x-icon name="user-plus" class="w-4 h-4" />
                                                    Asignarme
                                                </button>
                                            </form>
                                        @elseif ($task->assignee_id == $yo->id)
                                            <form method="POST" action="{{ route('tasks.assign', $task) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="assignee_id" value="">
                                                <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 text-sm rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">
                                                    <x-icon name="x" class="w-4 h-4" />
                                                    Soltar tarea
                                                </button>
                                            </form>
                                        @endif

                                        <div class="flex gap-1 ms-auto">
                                            @if ($soyJefe || $task->assignee_id == $yo->id)
                                                <a href="{{ route('tasks.edit', $task) }}" class="p-2 rounded-md text-gray-500 hover:bg-gray-100 hover:text-indigo-600" title="Editar">
                                                    <x-icon name="pencil" class="w-5 h-5" />
                                                </a>
                                            @endif

                                            @if ($soyJefe)
                                                <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('¿Eliminar esta tarea?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-2 rounded-md text-gray-500 hover:bg-red-50 hover:text-red-600" title="Eliminar">
                                                        <x-icon name="trash" class="w-5 h-5" />
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <p class="text-sm text-gray-500">El proyecto esta finalizado</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bg-white shadow-sm rounded-xl p-10 text-center text-gray-500">
                            <x-icon name="list" class="w-10 h-10 mx-auto text-gray-300" />
                            <p class="mt-3">Este proyecto aun no tiene tareas</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @if ($abierto)
        <x-modal name="nueva-tarea" :show="$erroresTarea" focusable>
            <form method="POST" action="{{ route('tasks.store', $project) }}" class="p-6 space-y-5">
                @csrf

                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-900">Nueva tarea</h2>
                    <button type="button" x-on:click="$dispatch('close')" class="p-1 rounded-full text-gray-400 hover:bg-gray-100">
                        <x-icon name="x" class="w-5 h-5" />
                    </button>
                </div>

                <div>
                    <!--Nombre-->
                    <x-input-label for="name" value="Nombre" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required minlength="3" maxlength="100" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <!--descripcion-->

                    <x-input-label for="description" value="Descripcion" />
                    <textarea id="description" name="description" rows="3" required minlength="5" maxlength="1000"
                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="estimated_hours" value="Horas estimadas" />
                        <x-text-input id="estimated_hours" name="estimated_hours" type="number" step="0.5" min="0.5" max="999"
                            class="mt-1 block w-full" :value="old('estimated_hours')" required />
                        <x-input-error :messages="$errors->get('estimated_hours')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="assignee_id" value="Encargado de la tarea" />
                        <select id="assignee_id" name="assignee_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Sin asignar</option>
                            @if ($soyJefe)
                                @foreach ($miembros as $miembro)
                                    <option value="{{ $miembro->id }}" @selected(old('assignee_id') == $miembro->id)>{{ $miembro->username }}</option>
                                @endforeach
                            @else
                                <option value="{{ $yo->id }}" @selected(old('assignee_id') == $yo->id)>Yo ({{ $yo->username }})</option>
                            @endif
                        </select>
                        <x-input-error :messages="$errors->get('assignee_id')" class="mt-2" />
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500">
                        <x-icon name="plus" class="w-4 h-4" />
                        Crear tarea
                    </button>
                </div>
            </form>
        </x-modal>
    @endif
</x-app-layout>
