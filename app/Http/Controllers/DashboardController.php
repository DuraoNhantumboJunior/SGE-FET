<?php

namespace App\Http\Controllers;

use App\Models\Credencial;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const SEMANAS_NO_GRAFICO = 9;

    public function __invoke(Request $request): View
    {
        $user = $request->user();

        // Admin vê o sistema todo; o estudante vê só os seus pedidos.
        $pedidos = $user->isAdmin() ? Credencial::query() : $user->credenciais();

        $contagens = (clone $pedidos)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $resumo = [
            'total' => (int) $contagens->sum(),
            'pendente' => (int) ($contagens['pendente'] ?? 0),
            'aprovado' => (int) ($contagens['aprovado'] ?? 0),
            'rejeitado' => (int) ($contagens['rejeitado'] ?? 0),
        ];

        $recentes = (clone $pedidos)
            ->with('user:id,name,student_id')
            ->latest()
            ->limit($user->isAdmin() ? 8 : 5)
            ->get();

        return view('dashboard', [
            'resumo' => $resumo,
            'recentes' => $recentes,
            'semanas' => $user->isAdmin() ? $this->pedidosPorSemana() : collect(),
        ]);
    }

    /**
     * Número de pedidos recebidos em cada uma das últimas semanas (a última é a atual).
     * Agrupado em PHP para funcionar igual em MySQL/MariaDB e SQLite.
     */
    private function pedidosPorSemana()
    {
        $inicio = now()->startOfWeek()->subWeeks(self::SEMANAS_NO_GRAFICO - 1);

        $porSemana = Credencial::where('created_at', '>=', $inicio)
            ->pluck('created_at')
            ->countBy(fn (Carbon $data) => $data->copy()->startOfWeek()->toDateString());

        return collect(range(0, self::SEMANAS_NO_GRAFICO - 1))->map(function (int $i) use ($inicio, $porSemana) {
            $semana = $inicio->copy()->addWeeks($i);

            return [
                'rotulo' => $semana->format('d/m'),
                'total' => $porSemana[$semana->toDateString()] ?? 0,
            ];
        });
    }
}
