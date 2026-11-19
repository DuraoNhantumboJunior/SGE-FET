<?php

namespace Tests\Feature;

use App\Models\Credencial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function pedido(User $user, string $status, string $destino): Credencial
    {
        return Credencial::forceCreate([
            'user_id' => $user->id,
            'diretor' => 'Faculdade de Engenharia e Tecnologias',
            'idade' => 22,
            'data_emissao_bi' => '2024-01-10',
            'local_recolha' => $destino,
            'motivo' => 'Estágio curricular',
            'comprovativo_inscricao_path' => 'credenciais/comprovativos/x.pdf',
            'status' => $status,
        ]);
    }

    public function test_student_sees_only_their_own_requests(): void
    {
        $aluno = User::factory()->create();
        $outro = User::factory()->create();
        $this->pedido($aluno, 'aprovado', 'Destino do Aluno');
        $this->pedido($outro, 'pendente', 'Destino de Outro');

        $this->actingAs($aluno)->get('/dashboard')
            ->assertOk()
            ->assertSee('Destino do Aluno')
            ->assertDontSee('Destino de Outro')
            ->assertDontSee('Pedidos por semana');
    }

    public function test_admin_sees_all_requests_and_weekly_chart(): void
    {
        $admin = User::factory()->admin()->create();
        $aluno = User::factory()->create(['name' => 'Anabela Cossa']);
        $this->pedido($aluno, 'pendente', 'INE');
        $this->pedido($aluno, 'rejeitado', 'EDM');

        $this->actingAs($admin)->get('/dashboard')
            ->assertOk()
            ->assertSee('Anabela Cossa')
            ->assertSee('Pedidos por semana')
            ->assertSee('1 pedido aguarda análise.')
            ->assertViewHas('resumo', ['total' => 2, 'pendente' => 1, 'aprovado' => 0, 'rejeitado' => 1]);
    }
}
