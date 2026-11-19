<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FET - UP') }}</title>

        @include('partials.favicon')

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">

        @include('partials.theme-script')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    {{-- <x-guest-layout wide> dá um cartão mais largo (ex.: registo). --}}
    <body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-zinc-950 dark:text-zinc-100">
        <x-theme-toggle class="fixed right-4 top-4 z-10" />

        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-8 sm:py-12">
            <a href="{{ url('/') }}" class="mb-6">
                <x-brand-logo class="h-10 sm:h-12" />
            </a>

            <div class="w-full {{ $attributes->has('wide') ? 'sm:max-w-xl' : 'sm:max-w-md' }} rounded-2xl border border-gray-200 bg-white px-5 py-8 shadow-xl sm:px-8 dark:border-zinc-800 dark:bg-zinc-900">
                {{ $slot }}
            </div>

            <p class="mt-8 text-center text-xs text-gray-500 dark:text-zinc-500">
                &copy; {{ date('Y') }} Faculdade de Engenharia e Tecnologias – UP Maputo
            </p>
        </div>
    </body>
</html>
