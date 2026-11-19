<x-guest-layout>
    <h1 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">{{ __('Confirmar senha') }}</h1>
    <p class="mb-6 text-sm text-gray-600 dark:text-zinc-400">
        {{ __('Esta é uma área protegida. Confirme a sua senha para continuar.') }}
    </p>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Senha')" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">
            {{ __('Confirmar') }}
        </x-primary-button>
    </form>
</x-guest-layout>
