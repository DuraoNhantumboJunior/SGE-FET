<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-zinc-100 sm:text-2xl">
            {{ __('Gestão de Estudantes') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-zinc-400">
            {{ $estudantes->count() }} {{ $estudantes->count() === 1 ? 'estudante' : 'estudantes' }} com pedidos de credencial.
        </p>
    </x-slot>

    @php
        $btnIcone = 'inline-flex items-center justify-center rounded-lg border p-2 transition';
    @endphp

    <x-card class="overflow-hidden">
        @if ($estudantes->isEmpty())
            <p class="px-6 py-16 text-center text-gray-500 dark:text-zinc-400">Ainda não há pedidos de credencial.</p>
        @else
            <ul class="divide-y divide-gray-200 dark:divide-zinc-800">
                {{-- Cabeçalho só nos ecrãs grandes; em telemóvel cada linha vira um cartão --}}
                <li class="hidden bg-gray-50 px-6 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500 lg:grid lg:grid-cols-12 lg:gap-4 dark:bg-zinc-800/50 dark:text-zinc-400">
                    <span class="col-span-4">Estudante</span>
                    <span class="col-span-3">Curso / Nº</span>
                    <span class="col-span-2 text-center">Inscrição</span>
                    <span class="col-span-1 text-center">Estado</span>
                    <span class="col-span-2 text-right">Ações</span>
                </li>

                @foreach ($estudantes as $estudante)
                    @php($ultimoPedido = $estudante->credenciais->sortBy('created_at')->last())

                    <li class="grid grid-cols-1 gap-3 p-4 transition-colors hover:bg-gray-50 sm:px-6 lg:grid-cols-12 lg:items-center lg:gap-4 dark:hover:bg-zinc-800/40">
                        {{-- Estudante --}}
                        <div class="flex min-w-0 items-center gap-3 lg:col-span-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                {{ mb_substr($estudante->name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <div class="truncate text-sm font-bold text-gray-900 dark:text-zinc-100">{{ $estudante->name }}</div>
                                <div class="truncate text-xs text-gray-500 dark:text-zinc-400">{{ $estudante->email }}</div>
                            </div>
                            @if ($ultimoPedido)
                                <x-status-badge :status="$ultimoPedido->status" class="ms-auto shrink-0 lg:hidden" />
                            @endif
                        </div>

                        {{-- Curso --}}
                        <div class="text-sm lg:col-span-3">
                            <span class="block font-medium text-gray-700 dark:text-zinc-300">{{ $estudante->curso }}</span>
                            <span class="font-mono text-xs text-gray-500 dark:text-zinc-400">#{{ $estudante->student_id }}</span>
                        </div>

                        {{-- Anexo --}}
                        <div class="lg:col-span-2 lg:text-center">
                            @if ($ultimoPedido && $ultimoPedido->comprovativo_inscricao_path)
                                <a href="{{ asset('storage/' . $ultimoPedido->comprovativo_inscricao_path) }}" target="_blank"
                                   class="inline-flex items-center rounded-lg border border-gray-200 bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                                    <svg class="me-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.414a4 4 0 00-5.656-5.656l-6.415 6.414a6 6 0 108.486 8.486L20.5 13" />
                                    </svg>
                                    Ver Comprovativo
                                </a>
                            @else
                                <span class="text-xs italic text-gray-500 dark:text-zinc-400">Sem ficheiro</span>
                            @endif
                        </div>

                        {{-- Estado (ecrãs grandes) --}}
                        <div class="hidden lg:col-span-1 lg:block lg:text-center">
                            @if ($ultimoPedido)
                                <x-status-badge :status="$ultimoPedido->status" />
                            @else
                                <span class="text-xs text-gray-400 dark:text-zinc-500">—</span>
                            @endif
                        </div>

                        {{-- Ações --}}
                        <div class="flex flex-wrap items-center gap-2 lg:col-span-2 lg:justify-end">
                            @if ($ultimoPedido)
                                @if ($ultimoPedido->status === 'pendente')
                                    <form action="{{ route('admin.credenciais.status', $ultimoPedido->id) }}" method="POST" class="flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <button name="status" value="aprovado" title="Aprovar pedido" aria-label="Aprovar pedido"
                                                class="{{ $btnIcone }} border-emerald-200 text-emerald-700 hover:bg-emerald-50 dark:border-emerald-900 dark:text-emerald-400 dark:hover:bg-emerald-950/50">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                        </button>
                                        <button name="status" value="rejeitado" title="Rejeitar pedido" aria-label="Rejeitar pedido"
                                                class="{{ $btnIcone }} border-rose-200 text-rose-700 hover:bg-rose-50 dark:border-rose-900 dark:text-rose-400 dark:hover:bg-rose-950/50">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                        </button>
                                    </form>
                                @endif

                                @if ($ultimoPedido->status === 'aprovado')
                                    <a href="{{ route('credencial.pdf', $ultimoPedido->id) }}" target="_blank"
                                       class="inline-flex items-center rounded-xl bg-emerald-600 px-3 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700">
                                        <svg class="me-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        Gerar PDF
                                    </a>
                                @endif

                                @if ($ultimoPedido->status !== 'pendente')
                                    <form action="{{ route('admin.credenciais.status', $ultimoPedido->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button name="status" value="pendente" title="Reavaliar pedido" aria-label="Reavaliar pedido"
                                                class="{{ $btnIcone }} border-gray-200 text-gray-500 hover:bg-gray-100 hover:text-blue-700 dark:border-zinc-700 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-blue-300">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>
</x-app-layout>
