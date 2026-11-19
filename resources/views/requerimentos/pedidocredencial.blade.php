<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-zinc-100 sm:text-2xl">
            {{ __('Requerimento de Credencial') }}
        </h2>
    </x-slot>

    <div class="mx-auto max-w-4xl">
        <x-card class="p-5 sm:p-8">
            <header class="mb-6 border-b border-gray-200 pb-4 dark:border-zinc-800">
                <h3 class="text-lg font-bold text-blue-700 dark:text-blue-400">Dados do Requerimento</h3>
                <p class="text-sm text-gray-600 dark:text-zinc-400">Preencha os dados e anexe o comprovativo necessário para validar o seu pedido.</p>
            </header>

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
                    <p class="mb-1 font-semibold">Não foi possível submeter o pedido:</p>
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('credenciais.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <x-input-label for="diretor" :value="__('Exmo(a). Senhor(a) Director(a) da Faculdade/Escola/Delegação')" />
                    <x-text-input id="diretor" name="diretor" type="text" class="mt-1 block w-full" :value="old('diretor', 'Faculdade de Engenharia e Tecnologias')" required />
                </div>

                <div>
                    <x-input-label for="nome" :value="__('Nome Completo')" />
                    <x-text-input id="nome" name="nome" type="text" class="mt-1 block w-full" :value="Auth::user()->name" readonly />
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-input-label for="nacionalidade" :value="__('Nacionalidade')" />
                        <x-text-input id="nacionalidade" name="nacionalidade" type="text" class="mt-1 block w-full" :value="Auth::user()->nacionalidade" readonly />
                    </div>
                    <div>
                        <x-input-label for="idade" :value="__('Idade')" />
                        <x-text-input id="idade" name="idade" type="number" min="16" class="mt-1 block w-full" placeholder="Ex: 22" :value="old('idade')" required />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <x-input-label for="bi" :value="__('Nº do Bilhete de Identidade')" />
                        <x-text-input id="bi" name="bi" type="text" class="mt-1 block w-full" :value="Auth::user()->bi" readonly />
                    </div>
                    <div>
                        <x-input-label for="data_emissao" :value="__('Data de Emissão do BI')" />
                        <x-text-input id="data_emissao" name="data_emissao" type="date" class="mt-1 block w-full" :value="old('data_emissao')" required />
                    </div>
                </div>

                <div>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <x-input-label for="contacto" :value="__('Contacto')" />
                            <x-text-input id="contacto" type="text" class="mt-1 block w-full" :value="Auth::user()->contacto ?: '—'" readonly />
                        </div>
                        <div>
                            <x-input-label for="habilitacoes" :value="__('Habilitações / Especialidade')" />
                            <x-text-input id="habilitacoes" type="text" class="mt-1 block w-full" :value="Auth::user()->habilitacoes ?: '—'" readonly />
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-gray-500 dark:text-zinc-400">
                        Estes dados vêm do seu perfil e aparecem na credencial.
                        <a href="{{ route('profile.edit') }}" class="font-semibold text-blue-700 hover:text-blue-600 dark:text-blue-400 dark:hover:text-blue-300">Atualizar perfil</a>
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-input-label for="student_id" :value="__('Nº de Inscrição')" />
                        <x-text-input id="student_id" name="student_id" type="text" class="mt-1 block w-full" :value="Auth::user()->student_id" readonly />
                    </div>

                    <div>
                        <x-input-label for="comprovativo_inscricao" :value="__('Anexar Inscrição Semestral (PDF/JPG/PNG)')" />
                        <input type="file" id="comprovativo_inscricao" name="comprovativo_inscricao" accept=".pdf,.jpg,.jpeg,.png" required
                            class="mt-1 block w-full cursor-pointer rounded-xl border border-gray-300 bg-white text-sm text-gray-600 file:mr-4 file:cursor-pointer file:border-0 file:bg-blue-50 file:px-4 file:py-2.5 file:text-sm file:font-bold file:text-blue-700 hover:file:bg-blue-100 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300 dark:file:bg-zinc-800 dark:file:text-blue-300 dark:hover:file:bg-zinc-700" />
                        <x-input-error class="mt-2" :messages="$errors->get('comprovativo_inscricao')" />
                    </div>
                </div>

                <fieldset class="space-y-4 rounded-2xl border border-gray-200 bg-gray-50 p-4 sm:p-6 dark:border-zinc-800 dark:bg-zinc-950/40">
                    <legend class="px-1 text-sm font-semibold uppercase tracking-wider text-blue-700 dark:text-blue-400">Finalidade da Credencial</legend>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <x-input-label for="local_recolha" :value="__('Instituição de Destino')" />
                            <x-text-input id="local_recolha" name="local_recolha" type="text" class="mt-1 block w-full" placeholder="Ex: INE" :value="old('local_recolha')" required />
                        </div>
                        <div>
                            <x-input-label for="motivo" :value="__('Motivo / Assunto')" />
                            <x-text-input id="motivo" name="motivo" type="text" class="mt-1 block w-full" placeholder="Ex: Recolha de Dados" :value="old('motivo')" required />
                        </div>
                    </div>
                </fieldset>

                <div class="flex flex-col-reverse gap-4 border-t border-gray-200 pt-6 sm:flex-row sm:items-center sm:justify-between dark:border-zinc-800">
                    <p class="text-xs italic text-gray-500 dark:text-zinc-400 sm:max-w-xs">
                        * Certifique-se de que o documento anexado é legível para evitar o indeferimento do pedido.
                    </p>
                    <x-primary-button class="w-full sm:w-auto">
                        {{ __('Submeter Requerimento') }}
                    </x-primary-button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>
