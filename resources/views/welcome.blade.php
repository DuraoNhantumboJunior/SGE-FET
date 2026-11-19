<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>FET - Faculdade de Engenharias e Tecnologias</title>

    @include('partials.favicon')

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">

    @include('partials.theme-script')

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="bg-gray-50 text-gray-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">

    <nav class="sticky top-0 z-50 border-b border-gray-200 bg-white/80 backdrop-blur-md dark:border-zinc-800 dark:bg-zinc-900/80">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-3 sm:h-20">
                <div class="flex min-w-0 items-center">
                    <x-brand-logo class="h-8 sm:h-11" />
                </div>

                <div class="shrink-0">
                    @if (Route::has('login'))
                    <div class="flex items-center gap-2 sm:gap-4">
                        <x-theme-toggle />
                        @auth
                        <a href="{{ url('/dashboard') }}" class="rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 sm:px-5 sm:py-2.5">Painel</a>
                        @else
                        <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-700 dark:text-zinc-300 dark:hover:text-white">Entrar</a>
                        @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-lg bg-zinc-900 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-zinc-800 dark:bg-blue-600 dark:hover:bg-blue-500 sm:px-5 sm:py-2.5">Registar</a>
                        @endif
                        @endauth
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <section class="relative overflow-hidden bg-gradient-to-br from-blue-700 to-indigo-900 py-16 text-white sm:py-24 dark:from-blue-900 dark:to-zinc-950">
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <h1 class="text-3xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                Faculdade de Engenharias e Tecnologias
            </h1>
            <p class="mx-auto mt-6 max-w-2xl text-base text-blue-100 sm:text-lg dark:text-zinc-300">
                Formando profissionais inovadores e éticos para os desafios da engenharia em Moçambique.
            </p>
            <div class="mt-10">
                <a href="#about" class="inline-block rounded-full bg-white px-8 py-3 text-sm font-bold text-blue-700 shadow-xl transition hover:bg-gray-100">
                    Saiba Mais
                </a>
            </div>
        </div>
    </section>

    <section id="about" class="py-14 sm:py-20">
        <div class="mx-auto max-w-4xl px-4 text-center">
            <h2 class="text-2xl font-bold sm:text-3xl text-gray-900 dark:text-white">Sobre a FET</h2>
            <p class="mt-6 text-base leading-7 sm:text-lg sm:leading-8 text-gray-600 dark:text-zinc-400">
                A Faculdade de Engenharias e Tecnologias (FET) da Universidade Pedagógica de Maputo proporciona educação de qualidade e pesquisa avançada, focando no desenvolvimento socioeconômico nacional.
            </p>
        </div>
    </section>

    <section class="bg-gray-100 py-14 sm:py-20 dark:bg-zinc-900/50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-8">
                <div class="group rounded-2xl border border-gray-200 bg-white p-6 transition hover:shadow-lg sm:p-8 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
                        <i class="bi bi-bullseye text-2xl"></i>
                    </div>
                    <h3 class="mt-6 text-xl font-bold text-gray-900 dark:text-white">Missão</h3>
                    <p class="mt-2 text-gray-600 dark:text-zinc-400">Ensino de excelência em engenharia e tecnologia, promovendo pesquisa e inovação.</p>
                </div>

                <div class="group rounded-2xl border border-gray-200 bg-white p-6 transition hover:shadow-lg sm:p-8 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400">
                        <i class="bi bi-eye text-2xl"></i>
                    </div>
                    <h3 class="mt-6 text-xl font-bold text-gray-900 dark:text-white">Visão</h3>
                    <p class="mt-2 text-gray-600 dark:text-zinc-400">Ser referência nacional em educação tecnológica e científica com líderes éticos.</p>
                </div>

                <div class="group rounded-2xl border border-gray-200 bg-white p-6 transition hover:shadow-lg sm:p-8 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-purple-100 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400">
                        <i class="bi bi-award text-2xl"></i>
                    </div>
                    <h3 class="mt-6 text-xl font-bold text-gray-900 dark:text-white">Valores</h3>
                    <p class="mt-2 text-gray-600 dark:text-zinc-400">Ética, qualidade, responsabilidade social e compromisso com a excelência.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="border-t border-gray-200 bg-white py-12 dark:border-zinc-800 dark:bg-zinc-950">
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <p class="text-gray-500 dark:text-zinc-500">&copy; {{ date('Y') }} Faculdade de Engenharias e Tecnologias - UP</p>
            <div class="mt-4 flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm text-gray-500 dark:text-zinc-400">
                <span>Email: upfet@gmail.com</span>
                <span>Maputo, Moçambique</span>
            </div>
        </div>
    </footer>

</body>

</html>