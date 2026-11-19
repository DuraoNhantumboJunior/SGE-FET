<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    /**
     * O formulário de perfil envia sempre todos os campos académicos.
     */
    private function dadosDoPerfil(User $user, array $alteracoes = []): array
    {
        return array_merge([
            'name' => $user->name,
            'email' => $user->email,
            'bi' => $user->bi,
            'student_id' => $user->student_id,
            'curso' => $user->curso,
            'habilitacoes' => $user->habilitacoes,
            'regime' => $user->regime,
            'contacto' => $user->contacto,
        ], $alteracoes);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', $this->dadosDoPerfil($user, [
                'name' => 'Ana Macuácua',
                'email' => 'ana@example.com',
                'contacto' => '871234567',
                'regime' => 'pos-laboral',
                'habilitacoes' => 'Engenharia de Redes',
            ]));

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Ana Macuácua', $user->name);
        $this->assertSame('ana@example.com', $user->email);
        $this->assertSame('871234567', $user->contacto);
        $this->assertSame('pos-laboral', $user->regime);
        $this->assertSame('Engenharia de Redes', $user->habilitacoes);
        $this->assertNull($user->email_verified_at);
    }

    public function test_profile_rejects_bi_and_student_number_of_another_user(): void
    {
        $outro = User::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/profile')
            ->patch('/profile', $this->dadosDoPerfil($user, [
                'bi' => $outro->bi,
                'student_id' => $outro->student_id,
            ]))
            ->assertSessionHasErrors(['bi', 'student_id'])
            ->assertRedirect('/profile');

        $this->assertNotSame($outro->bi, $user->refresh()->bi);
    }

    public function test_profile_keeps_own_bi_and_student_number(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch('/profile', $this->dadosDoPerfil($user))
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');
    }

    public function test_profile_rejects_invalid_contact_number(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/profile')
            ->patch('/profile', $this->dadosDoPerfil($user, ['contacto' => '12345']))
            ->assertSessionHasErrors('contacto')
            ->assertRedirect('/profile');
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', $this->dadosDoPerfil($user, [
                'name' => 'Ana Macuácua',
            ]));

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
