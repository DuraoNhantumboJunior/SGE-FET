<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-zinc-100 sm:text-2xl">
            {{ __('Perfil de Utilizador') }}
        </h2>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-6">
        <x-card class="p-5 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </x-card>

        <x-card class="p-5 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </x-card>

        <x-card class="p-5 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </x-card>
    </div>
</x-app-layout>
