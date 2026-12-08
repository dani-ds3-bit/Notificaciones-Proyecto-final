<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-indigo-50 text-gray-900">
        <div class="min-h-screen flex flex-col items-center justify-center px-6">
            <x-logo-trazzo class="h-16 w-auto text-gray-900" />

            <h1 class="mt-6 text-3xl font-semibold text-center">Gestor de Proyectos en Equipo</h1>
            <p class="mt-3 text-gray-600 text-center max-w-xl">
                Organiza proyectos, reparte tareas entre tu equipo y compara las horas planeadas contra las horas reales
            </p>

            <div class="mt-8 flex gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-500">Ir al panel</a>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="px-5 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-500">Iniciar sesion</a>
                    <a href="{{ route('register') }}" class="px-5 py-2 rounded-md border border-indigo-600 text-indigo-700 hover:bg-white">Registrarse</a>
                @endguest
            </div>
        </div>
    </body>
</html>
