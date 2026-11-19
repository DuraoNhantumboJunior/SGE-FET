<x-guest-layout>
    <h1 class="mb-6 text-center text-2xl font-extrabold tracking-tight text-gray-900 dark:text-white">
        {{ __('Entrar na FET') }}
    </h1>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <div class="relative mt-1">
                <i class="bi bi-person pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-gray-400 dark:text-zinc-500"></i>
                <x-text-input id="email" class="block w-full pl-9" type="email" name="email" :value="old('email')"
                              required autofocus autocomplete="username" placeholder="exemplo@up.ac.mz" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Senha')" />
            <div class="relative mt-1">
                <i class="bi bi-lock pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-gray-400 dark:text-zinc-500"></i>
                <x-text-input id="password" class="block w-full pl-9" type="password" name="password"
                              required autocomplete="current-password" placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
            <label for="remember_me" class="inline-flex cursor-pointer items-center">
                <input id="remember_me" type="checkbox" name="remember"
                       class="h-4 w-4 rounded border-gray-300 bg-white text-blue-600 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-800 dark:focus:ring-offset-zinc-900">
                <span class="ms-2 text-gray-600 dark:text-zinc-400">{{ __('Lembrar-me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="font-medium text-blue-700 hover:text-blue-600 dark:text-blue-400 dark:hover:text-blue-300" href="{{ route('password.request') }}">
                    {{ __('Esqueceu a senha?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full">
            {{ __('Entrar') }}
        </x-primary-button>

        @if (Route::has('register'))
            <p class="text-center text-sm text-gray-600 dark:text-zinc-400">
                {{ __('Não tem conta?') }}
                <a href="{{ route('register') }}" class="font-semibold text-blue-700 hover:text-blue-600 dark:text-blue-400 dark:hover:text-blue-300">{{ __('Registe-se') }}</a>
            </p>
        @endif
    </form>
</x-guest-layout>
