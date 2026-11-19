<x-guest-layout>
    <h1 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">{{ __('Recuperar senha') }}</h1>
    <p class="mb-6 text-sm text-gray-600 dark:text-zinc-400">
        {{ __('Indique o seu email e enviaremos um link para definir uma nova senha.') }}
    </p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">
            {{ __('Enviar link de recuperação') }}
        </x-primary-button>

        <p class="text-center text-sm">
            <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:text-blue-600 dark:text-blue-400 dark:hover:text-blue-300">{{ __('Voltar ao login') }}</a>
        </p>
    </form>
</x-guest-layout>
