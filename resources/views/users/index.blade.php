<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Usuarios</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2 px-3">Nombre</th>
                                <th class="py-2 px-3">Usuario</th>
                                <th class="py-2 px-3 hidden md:table-cell">Correo</th>
                                <th class="py-2 px-3 hidden md:table-cell">Telefono</th>
                                <th class="py-2 px-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr class="border-b">
                                    <td class="py-2 px-3">{{ $user->name }} {{ $user->last_name }}</td>
                                    <td class="py-2 px-3">{{ $user->username }}</td>
                                    <td class="py-2 px-3 hidden md:table-cell">{{ $user->email }}</td>
                                    <td class="py-2 px-3 hidden md:table-cell">{{ $user->phone }}</td>
                                    <td class="py-2 px-3 text-right">
                                        <a href="{{ route('users.show', $user) }}" class="inline-flex items-center px-4 py-1.5 rounded-md bg-indigo-600 text-white text-sm font-semibold shadow-sm hover:bg-indigo-500">Ver</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 px-3 text-gray-500">No hay usuarios registrados</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
