@props(['status'])

@php
    $colores = match ($status) {
        'agendado'    => 'bg-gray-100 text-gray-700',
        'en_proceso'  => 'bg-blue-100 text-blue-700',
        'en_revision' => 'bg-yellow-100 text-yellow-800',
        'finalizado'  => 'bg-green-100 text-green-700',
        default       => 'bg-gray-100 text-gray-700',
    };

    // el texto sale de Task::STATUSES
    $texto = \App\Models\Task::STATUSES[$status] ?? $status;
@endphp

<span {{ $attributes->merge(['class' => "inline-block px-2 py-0.5 rounded-full text-xs font-semibold $colores"]) }}>
    {{ $texto }}
</span>
