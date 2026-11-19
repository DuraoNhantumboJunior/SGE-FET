<x-app-layout>
    {{-- Usar sempre a forma em bloco aqui: a forma inline antes de um bloco confunde o compilador do Blade. --}}
    @php
        $isAdmin = Auth::user()->isAdmin();
    @endphp

    <x-slot name="header">
        <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-zinc-100 sm:text-2xl">
            {{ __('Painel de Controlo') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-zinc-400">
            Olá, {{ Auth::user()->name }}.
            {{ $isAdmin ? 'Resumo de todos os pedidos de credencial.' : 'Resumo dos seus pedidos de credencial.' }}
        </p>
    </x-slot>

    @php
        $indicadores = [
            ['rotulo' => $isAdmin ? 'Pedidos recebidos' : 'Pedidos feitos', 'valor' => $resumo['total'], 'cor' => 'text-gray-900 dark:text-white'],
            ['rotulo' => 'Pendentes', 'valor' => $resumo['pendente'], 'cor' => 'text-amber-600 dark:text-amber-400'],
            ['rotulo' => 'Aprovados', 'valor' => $resumo['aprovado'], 'cor' => 'text-emerald-600 dark:text-emerald-400'],
            ['rotulo' => 'Rejeitados', 'valor' => $resumo['rejeitado'], 'cor' => 'text-rose-600 dark:text-rose-400'],
        ];

        $atalhos = [
            [
                'href' => route('credenciais.create'),
                'titulo' => 'Requisitar Credencial',
                'texto' => 'Submeter um novo pedido de credencial.',
                'cor' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
                'hover' => 'hover:border-blue-400 dark:hover:border-blue-600',
                'icone' => 'M12 4v16m8-8H4',
            ],
            [
                'href' => route('credenciais.index'),
                'titulo' => 'Meus Pedidos',
                'texto' => 'Acompanhar o estado das solicitações.',
                'cor' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300',
                'hover' => 'hover:border-emerald-400 dark:hover:border-emerald-600',
                'icone' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
            ],
        ];

        if ($isAdmin) {
            $atalhos[] = [
                'href' => route('admin.estudantes'),
                'titulo' => 'Estudantes',
                'texto' => $resumo['pendente'] > 0
                    ? $resumo['pendente'] . ' ' . ($resumo['pendente'] === 1 ? 'pedido aguarda' : 'pedidos aguardam') . ' análise.'
                    : 'Analisar pedidos e emitir credenciais.',
                'cor' => 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
                'hover' => 'hover:border-purple-400 dark:hover:border-purple-600',
                'icone' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
            ];
        }
    @endphp

    {{-- Indicadores --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @foreach ($indicadores as $indicador)
            <x-card class="p-4 sm:p-5">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-zinc-400">{{ $indicador['rotulo'] }}</p>
                <p class="mt-1 text-2xl font-bold tabular-nums sm:text-3xl {{ $indicador['cor'] }}">{{ $indicador['valor'] }}</p>
            </x-card>
        @endforeach
    </div>

    {{-- Atalhos --}}
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 sm:gap-6">
        @foreach ($atalhos as $atalho)
            <a href="{{ $atalho['href'] }}"
               class="group flex items-center gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition {{ $atalho['hover'] }} hover:shadow-md dark:border-zinc-800 dark:bg-zinc-900">
                <div class="shrink-0 rounded-xl p-3 {{ $atalho['cor'] }}">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $atalho['icone'] }}"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="font-bold text-gray-900 dark:text-white">{{ $atalho['titulo'] }}</h3>
                    <p class="text-sm text-gray-500 dark:text-zinc-400">{{ $atalho['texto'] }}</p>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 sm:mt-8 {{ $isAdmin ? 'lg:grid-cols-5' : '' }}">
        {{-- Pedidos por semana (admin) --}}
        @if ($isAdmin && $semanas->isNotEmpty())
            @php($maximo = max(1, $semanas->max('total')))
            <x-card class="p-5 sm:p-6 lg:col-span-2">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pedidos por semana</h3>
                <p class="mb-4 text-sm text-gray-500 dark:text-zinc-400">Últimas {{ $semanas->count() }} semanas</p>

                <div class="flex h-44 items-end gap-1.5 sm:gap-2" role="img"
                     aria-label="Pedidos por semana: {{ $semanas->map(fn ($s) => $s['rotulo'] . ' ' . $s['total'])->join(', ') }}">
                    @foreach ($semanas as $semana)
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-1">
                            <span class="text-[11px] font-semibold tabular-nums text-gray-600 dark:text-zinc-300">{{ $semana['total'] }}</span>
                            <div class="w-full rounded-t-md {{ $loop->last ? 'bg-blue-600 dark:bg-blue-500' : 'bg-blue-300 dark:bg-blue-800' }}"
                                 style="height: {{ max(2, round($semana['total'] / $maximo * 100)) }}%"
                                 title="Semana de {{ $semana['rotulo'] }}: {{ $semana['total'] }} pedidos"></div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2 flex gap-1.5 sm:gap-2">
                    @foreach ($semanas as $semana)
                        <span class="flex-1 text-center text-[10px] tabular-nums text-gray-500 dark:text-zinc-500">{{ $semana['rotulo'] }}</span>
                    @endforeach
                </div>
            </x-card>
        @endif

        {{-- Atividade recente --}}
        <x-card class="overflow-hidden {{ $isAdmin ? 'lg:col-span-3' : '' }}">
            <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-5 py-4 sm:px-6 dark:border-zinc-800">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Atividade Recente</h3>
                <a href="{{ $isAdmin ? route('admin.estudantes') : route('credenciais.index') }}"
                   class="text-sm font-semibold text-blue-700 hover:text-blue-600 dark:text-blue-400 dark:hover:text-blue-300">Ver todos</a>
            </div>

            @if ($recentes->isEmpty())
                <p class="px-5 py-10 text-center text-sm italic text-gray-500 sm:px-6 dark:text-zinc-400">
                    Nenhuma solicitação recente encontrada.
                </p>
            @else
                <ul class="divide-y divide-gray-200 dark:divide-zinc-800">
                    @foreach ($recentes as $pedido)
                        <li class="flex items-center gap-3 px-5 py-3 sm:px-6">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-gray-900 dark:text-zinc-100">
                                    {{ $isAdmin ? $pedido->user->name : $pedido->local_recolha }}
                                </p>
                                <p class="truncate text-xs text-gray-500 dark:text-zinc-400">
                                    {{ $isAdmin ? $pedido->local_recolha . ' · ' : '' }}{{ $pedido->motivo }}
                                </p>
                            </div>
                            <div class="flex shrink-0 flex-col items-end gap-1">
                                <x-status-badge :status="$pedido->status" />
                                <time datetime="{{ $pedido->created_at->toIso8601String() }}" title="{{ $pedido->created_at->format('d/m/Y H:i') }}"
                                      class="text-[11px] text-gray-500 dark:text-zinc-500">
                                    {{ $pedido->created_at->locale('pt')->diffForHumans() }}
                                </time>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>
    </div>
</x-app-layout>
