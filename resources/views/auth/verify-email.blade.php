<x-guest-layout>
    <h1 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">{{ __('Verifique o seu email') }}</h1>
    <p class="mb-6 text-sm text-gray-600 dark:text-zinc-400">
        {{ __('Obrigado pelo registo! Clique no link que enviámos para o seu email. Se não recebeu, podemos enviar outro.') }}
    </p>

    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status class="mb-4" :status="__('Enviámos um novo link de verificação para o seu email.')" />
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full sm:w-auto">
                {{ __('Reenviar email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-sm font-medium text-gray-600 underline hover:text-gray-900 dark:text-zinc-400 dark:hover:text-zinc-100 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-zinc-900">
                {{ __('Sair') }}
            </button>
        </form>
    </div>
</x-guest-layout>
