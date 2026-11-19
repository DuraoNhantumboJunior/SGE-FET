<?php

namespace Tests\Feature;

use App\Models\Credencial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CredencialTest extends TestCase
{
    use RefreshDatabase;

    private function dadosDoPedido(array $extra = []): array
    {
        return array_merge([
            'diretor' => 'Faculdade de Engenharia e Tecnologias',
            'idade' => 22,
            'data_emissao' => '2026-03-10',
            'local_recolha' => 'INE',
            'motivo' => 'Recolha de dados',
            'comprovativo_inscricao' => UploadedFile::fake()->create('inscricao.pdf', 100, 'application/pdf'),
        ], $extra);
    }

    public function test_request_form_can_be_rendered(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/credenciais/novo')
            ->assertOk()
            ->assertSee($user->contacto);
    }

    public function test_student_can_submit_a_credential_request(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/credenciais/enviar', $this->dadosDoPedido());

        $response->assertSessionHasNoErrors()->assertRedirect(route('dashboard'));

        $pedido = Credencial::sole();
        $this->assertSame($user->id, $pedido->user_id);
        $this->assertSame('INE', $pedido->local_recolha);
        $this->assertSame('pendente', $pedido->fresh()->status);
        Storage::disk('public')->assertExists($pedido->comprovativo_inscricao_path);
    }

    public function test_request_requires_the_enrolment_proof(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/credenciais/enviar', $this->dadosDoPedido(['comprovativo_inscricao' => null]))
            ->assertSessionHasErrors('comprovativo_inscricao');

        $this->assertSame(0, Credencial::count());
    }

    public function test_student_sees_their_own_requests(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->actingAs($user)->post('/credenciais/enviar', $this->dadosDoPedido());

        $this->get('/credenciais/meus-pedidos')
            ->assertOk()
            ->assertSee('INE')
            ->assertSee('pendente');
    }
}
