<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FET Credenciais') }}</title>

        @include('partials.favicon')

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @include('partials.theme-script')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white border-b border-gray-200 dark:bg-zinc-900 dark:border-zinc-800">
                    <div class="max-w-7xl mx-auto px-4 py-5 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-1 w-full max-w-7xl mx-auto px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
                {{-- Mensagens de sucesso vindas de redirect()->with('status', '...').
                     Os códigos do Breeze (profile-updated, etc.) são tratados nos próprios formulários. --}}
                @if (session('status') && ! in_array(session('status'), ['profile-updated', 'password-updated', 'verification-link-sent'], true))
                    <x-auth-session-status class="mb-6" :status="session('status')" />
                @endif

                {{ $slot }}
            </main>

            <footer class="border-t border-gray-200 py-6 text-center text-xs text-gray-500 dark:border-zinc-800 dark:text-zinc-500">
                &copy; {{ date('Y') }} Faculdade de Engenharia e Tecnologias – UP Maputo
            </footer>
        </div>
    </body>
</html>
