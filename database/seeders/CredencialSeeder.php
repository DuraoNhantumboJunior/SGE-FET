<?php

namespace Database\Seeders;

use App\Models\Credencial;
use App\Models\User;
use Database\Seeders\Support\FichaInscricaoPdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Simula ~2 meses de funcionamento: pedidos ao longo do período, os antigos já
 * decididos (aprovados/rejeitados) e os recentes ainda pendentes.
 *
 * Os pedidos gerados aqui usam comprovativos 'credenciais/comprovativos/seed-*.pdf'.
 * Ao correr de novo, só esses são apagados e recriados; pedidos reais ficam intactos.
 */
class CredencialSeeder extends Seeder
{
    private const PREFIXO = 'credenciais/comprovativos/seed-';

    private const DESTINOS = [
        'INE – Instituto Nacional de Estatística',
        'INSS – Instituto Nacional de Segurança Social',
        'EDM – Electricidade de Moçambique',
        'TDM – Telecomunicações de Moçambique',
        'CFM – Portos e Caminhos de Ferro de Moçambique',
        'Conselho Municipal de Maputo',
        'Hospital Central de Maputo',
        'Banco de Moçambique',
        'Águas da Região de Maputo',
        'Ministério da Educação e Desenvolvimento Humano',
        'Instituto de Investigação Agrária de Moçambique',
        'Escola Secundária Josina Machel',
    ];

    private const MOTIVOS = [
        'Recolha de dados para monografia',
        'Estágio curricular',
        'Estágio profissional',
        'Pesquisa para trabalho de fim de curso',
        'Visita de estudo',
        'Recolha de dados para relatório de estágio',
    ];

    /**
     * Pedido que já existia no dump (agora do estudante Celso Macuácua).
     */
    private const PEDIDO_ORIGINAL = 'credenciais/comprovativos/dSw4qQnp1KWnqkfvf9Q13bUvxMSUuDdxwTswipW6.pdf';

    private Carbon $inicio;

    private Carbon $agora;

    public function run(): void
    {
        mt_srand(2026); // dados iguais em cada execução

        $this->inicio = UserSeeder::inicioDoFuncionamento();
        $this->agora = now();

        $this->limparPedidosGerados();
        $this->ajustarPedidoOriginal();

        $estudantes = User::where('role', User::ROLE_ESTUDANTE)->orderBy('created_at')->orderBy('id')->get();
        $total = 0;

        foreach ($estudantes as $estudante) {
            // Quem se registou nos últimos dias pode ainda não ter feito pedidos.
            $diasDesdeRegisto = $estudante->created_at->diffInDays($this->agora);
            $quantos = $this->sortear([0 => 4, 1 => 40, 2 => 38, 3 => 18]);
            if ($diasDesdeRegisto < 3) {
                $quantos = min($quantos, 1);
            }

            $idade = mt_rand(20, 27);
            $emissaoBi = Carbon::create(mt_rand(2019, 2025), mt_rand(1, 12), mt_rand(1, 28));
            $ultimo = $estudante->created_at->copy()->addHours(mt_rand(2, 30));

            for ($i = 0; $i < $quantos && $ultimo->lt($this->agora); $i++) {
                $pedido = $this->criarPedido($estudante, $ultimo, $idade, $emissaoBi);
                $total++;

                // Metade dos rejeitados volta a submeter, com o mesmo destino, poucos dias depois.
                if ($pedido->status === 'rejeitado' && mt_rand(1, 2) === 1) {
                    $resubmissao = $pedido->updated_at->copy()->addDays(mt_rand(1, 4));
                    if ($resubmissao->lt($this->agora)) {
                        $this->criarPedido($estudante, $resubmissao, $idade, $emissaoBi, $pedido->local_recolha, $pedido->motivo);
                        $total++;
                    }
                }

                $ultimo = $pedido->created_at->copy()->addDays(mt_rand(5, 18));
            }
        }

        $this->command?->info("{$total} pedidos gerados entre {$this->inicio->format('d/m/Y')} e {$this->agora->format('d/m/Y')}.");
    }

    private function criarPedido(User $estudante, Carbon $aPartirDe, int $idade, Carbon $emissaoBi, ?string $destino = null, ?string $motivo = null): Credencial
    {
        $criado = $this->diaUtil($aPartirDe->copy()->addHours(mt_rand(0, 72)));
        if ($criado->gt($this->agora)) {
            // Cairia no futuro: vai para o último dia útil, em horário de expediente.
            $criado = $this->agora->copy()->subDay()->setTime(mt_rand(8, 15), mt_rand(0, 59));
            while ($criado->isWeekend()) {
                $criado->subDay();
            }
            $criado = $criado->max($aPartirDe);
        }

        [$status, $decidido] = $this->decisao($criado);

        $pedido = new Credencial;
        $pedido->forceFill([
            'user_id' => $estudante->id,
            'diretor' => 'Faculdade de Engenharia e Tecnologias',
            'idade' => $idade,
            'data_emissao_bi' => $emissaoBi->toDateString(),
            'local_recolha' => $destino ?? self::DESTINOS[array_rand(self::DESTINOS)],
            'motivo' => $motivo ?? self::MOTIVOS[array_rand(self::MOTIVOS)],
            'comprovativo_inscricao_path' => 'pendente', // substituído abaixo, depois de ter id
            'status' => $status,
            'created_at' => $criado,
            'updated_at' => $decidido,
        ])->save();

        // Sufixo aleatório: várias bases (ex.: testes em SQLite) partilham a pasta storage,
        // e só o id faria um ficheiro de uma base sobrepor o de outra.
        $caminho = self::PREFIXO . $pedido->id . '-' . Str::lower(Str::random(8)) . '.pdf';
        Storage::disk('public')->put($caminho, $this->comprovativoPdf($estudante, $criado));
        // Sem timestamps para não mexer no updated_at da decisão; reativar logo a seguir,
        // porque com timestamps desligados o Eloquent deixa de converter created_at em Carbon.
        $pedido->timestamps = false;
        $pedido->forceFill(['comprovativo_inscricao_path' => $caminho])->save();
        $pedido->timestamps = true;

        return $pedido;
    }

    /**
     * Pedidos com menos de ~4 dias úteis ainda estão em análise; os mais antigos
     * foram quase todos decididos 1–4 dias depois.
     *
     * @return array{0: string, 1: Carbon}
     */
    private function decisao(Carbon $criado): array
    {
        $idadeEmDias = $criado->diffInDays($this->agora);

        if ($idadeEmDias < 6 || mt_rand(1, 100) <= 7) {
            return ['pendente', $criado->copy()];
        }

        $decidido = $this->diaUtil($criado->copy()->addDays(mt_rand(1, 4))->setTime(mt_rand(9, 15), mt_rand(0, 59)));
        if ($decidido->gt($this->agora)) {
            $decidido = $this->agora->copy()->subHours(mt_rand(1, 5));
        }

        return [mt_rand(1, 100) <= 82 ? 'aprovado' : 'rejeitado', $decidido];
    }

    /**
     * Empurra sábados e domingos para segunda-feira e põe a hora no expediente.
     */
    private function diaUtil(Carbon $data): Carbon
    {
        // Fora de horas passa para a manhã seguinte (nunca para trás no tempo).
        if ($data->hour >= 17) {
            $data->addDay()->setTime(mt_rand(7, 10), mt_rand(0, 59));
        } elseif ($data->hour < 7) {
            $data->setTime(mt_rand(7, 10), mt_rand(0, 59));
        }

        while ($data->isWeekend()) {
            $data->addDay();
        }

        return $data;
    }

    private function sortear(array $pesos): int
    {
        $alvo = mt_rand(1, array_sum($pesos));
        foreach ($pesos as $valor => $peso) {
            if (($alvo -= $peso) <= 0) {
                return $valor;
            }
        }

        return array_key_first($pesos);
    }

    private function limparPedidosGerados(): void
    {
        $gerados = Credencial::where('comprovativo_inscricao_path', 'like', self::PREFIXO . '%')->get();
        Storage::disk('public')->delete($gerados->pluck('comprovativo_inscricao_path')->all());
        Credencial::whereKey($gerados->modelKeys())->delete();
    }

    /**
     * O pedido do dump passa a ser o primeiro do sistema, aprovado na primeira semana.
     */
    private function ajustarPedidoOriginal(): void
    {
        $dono = User::where('email', 'celso.macuacua@example.com')->first();
        if (! $dono) {
            return;
        }

        // Na base real o pedido ainda aponta para o ficheiro carregado pelo Durão (com o nome dele).
        // Passa a usar uma ficha gerada em nome do Celso; o ficheiro original fica no disco, intocado.
        // Em execuções seguintes o pedido já foi apagado por limparPedidosGerados() e é recriado.
        $pedido = Credencial::where('comprovativo_inscricao_path', self::PEDIDO_ORIGINAL)->first() ?? new Credencial;
        $criado = $this->diaUtil($this->inicio->copy()->addDays(2)->setTime(10, 18));
        $caminho = self::PREFIXO . 'original-' . Str::lower(Str::random(8)) . '.pdf';

        $pedido->forceFill([
            'comprovativo_inscricao_path' => $caminho,
            'user_id' => $dono->id,
            'diretor' => 'Faculdade de Engenharia e Tecnologias',
            'idade' => 26,
            'data_emissao_bi' => '2026-03-10',
            'local_recolha' => 'INSS – Instituto Nacional de Segurança Social',
            'motivo' => 'Recolha de dados',
            'status' => 'aprovado',
            'created_at' => $criado,
            'updated_at' => $this->diaUtil($criado->copy()->addDays(1)->setTime(11, 47)),
        ])->save();

        Storage::disk('public')->put($caminho, $this->comprovativoPdf($dono, $criado));
    }

    /**
     * Ficha de Inscrição Semestral de demonstração, com o layout do documento oficial da UP.
     * O estudante imprime-a pouco antes de submeter o pedido.
     */
    private function comprovativoPdf(User $estudante, Carbon $pedidoEm): string
    {
        $impressoEm = $pedidoEm->copy()->subDays(mt_rand(0, 2))->max($estudante->created_at);

        return (new FichaInscricaoPdf)->gerar($estudante, $impressoEm);
    }
}
