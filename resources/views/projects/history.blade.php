<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('projects.show', $project) }}" aria-label="Volver al proyecto" class="p-2 rounded-full text-gray-500 hover:bg-gray-100" title="Volver">
                <x-icon name="arrow-left" class="w-5 h-5" />
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Historial de {{ $project->name }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2 px-3 hidden sm:table-cell">Cuando</th>
                                <th class="py-2 px-3">Quien</th>
                                <th class="py-2 px-3">Que hizo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($project->activities as $actividad)
                                <tr class="border-b">
                                    <td class="py-2 px-3 whitespace-nowrap text-gray-500 hidden sm:table-cell">{{ $actividad->created_at->format('d/m/Y H:i') }}</td>
                                    {{-- por si el usuario elimino su cuenta --}}
                                    <td class="py-2 px-3 font-semibold align-top">{{ $actividad->user ? $actividad->user->username : 'usuario eliminado' }}</td>
                                    <td class="py-2 px-3">{{ $actividad->description }}<span class="block sm:hidden mt-0.5 text-xs text-gray-400">{{ $actividad->created_at->format('d/m/Y H:i') }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-4 px-3 text-gray-500">Todavia no hay movimientos</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
