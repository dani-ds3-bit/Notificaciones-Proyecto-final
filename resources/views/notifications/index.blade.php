<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" aria-label="Volver al panel" class="p-2 rounded-full text-gray-500 hover:bg-gray-100" title="Volver">
                    <x-icon name="arrow-left" class="w-5 h-5" />
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Notificaciones</h2>
            </div>

            @if (Auth::user()->unreadNotifications->count() > 0)
                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf
                    <button type="submit" class="text-sm text-indigo-600 hover:underline">Marcar todas como leidas</button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg divide-y">
                @forelse ($notifications as $notificacion)
                    {{-- las no leidas salen con fondo azul --}}
                    <a href="{{ route('notifications.read', $notificacion->id) }}"
                       class="block p-4 hover:bg-gray-50 {{ $notificacion->read_at ? '' : 'bg-indigo-50' }}">
                        <p class="text-sm text-gray-800">
                            @if (! $notificacion->read_at)
                                <span class="inline-block w-2 h-2 rounded-full bg-red-600 me-1"></span>
                            @endif
                            {{ $notificacion->data['message'] }}
                        </p>
                        <p class="text-xs text-gray-400 mt-1">{{ $notificacion->created_at->format('d/m/Y H:i') }}</p>
                    </a>
                @empty
                    <p class="p-6 text-sm text-gray-500">No tienes notificaciones</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
