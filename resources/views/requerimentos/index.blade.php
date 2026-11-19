<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-bold tracking-tight text-gray-900 dark:text-zinc-100 sm:text-2xl">
                {{ __('Meus Pedidos de Credencial') }}
            </h2>
            <a href="{{ route('credenciais.create') }}" class="inline-flex items-center rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-bold uppercase tracking-widest text-white shadow-sm transition hover:bg-blue-700 dark:hover:bg-blue-500">
                + Novo Pedido
            </a>
        </div>
    </x-slot>

    <x-card class="overflow-hidden">
        @if ($pedidos->isEmpty())
            <div class="px-6 py-16 text-center">
                <svg class="mx-auto mb-4 h-12 w-12 text-gray-300 dark:text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="text-gray-500 dark:text-zinc-400">Ainda não realizou nenhum pedido de credencial.</p>
            </div>
        @else
            {{-- Telemóvel: um cartão por pedido --}}
            <ul class="divide-y divide-gray-200 md:hidden dark:divide-zinc-800">
                @foreach ($pedidos as $pedido)
                    <li class="space-y-2 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-semibold text-gray-900 dark:text-zinc-100">{{ $pedido->local_recolha }}</p>
                                <p class="text-sm text-gray-500 dark:text-zinc-400">{{ $pedido->motivo }}</p>
                            </div>
                            <x-status-badge :status="$pedido->status" class="shrink-0" />
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500 dark:text-zinc-400">{{ $pedido->created_at->format('d/m/Y') }}</span>
                            <a href="{{ asset('storage/' . $pedido->comprovativo_inscricao_path) }}" target="_blank" class="font-semibold text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                Ver Anexo
                            </a>
                        </div>
                    </li>
                @endforeach
            </ul>

            {{-- Ecrãs maiores: tabela --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500 dark:bg-zinc-800/50 dark:text-zinc-400">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Data</th>
                            <th class="px-6 py-3 font-semibold">Destino</th>
                            <th class="px-6 py-3 font-semibold">Motivo</th>
                            <th class="px-6 py-3 text-center font-semibold">Estado</th>
                            <th class="px-6 py-3 text-right font-semibold">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-zinc-800">
                        @foreach ($pedidos as $pedido)
                            <tr class="transition-colors hover:bg-gray-50 dark:hover:bg-zinc-800/50">
                                <td class="whitespace-nowrap px-6 py-4 text-gray-600 dark:text-zinc-300">{{ $pedido->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-zinc-100">{{ $pedido->local_recolha }}</td>
                                <td class="px-6 py-4 text-gray-500 dark:text-zinc-400">{{ $pedido->motivo }}</td>
                                <td class="px-6 py-4 text-center"><x-status-badge :status="$pedido->status" /></td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ asset('storage/' . $pedido->comprovativo_inscricao_path) }}" target="_blank" class="font-semibold text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                        Ver Anexo
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>
</x-app-layout>
