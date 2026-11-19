<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Ana Macuácua',
            'email' => 'ana@example.com',
            'nacionalidade' => 'Moçambicana',
            'bi' => '110100000123A',
            'student_id' => '01.1234.2026',
            'curso' => 'Licenciatura em Informática',
            'habilitacoes' => 'Desenvolvimento de Sistemas',
            'regime' => 'laboral',
            'contacto' => '841234567',
            'password' => 'password',
            'password_confirmation' => 'password',
            // Tentativa de se registar como admin: tem de ser ignorada.
            'role' => User::ROLE_ADMIN,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'ana@example.com')->firstOrFail();
        $this->assertSame('110100000123A', $user->bi);
        $this->assertSame('01.1234.2026', $user->student_id);
        $this->assertSame('841234567', $user->contacto);
        $this->assertSame('Desenvolvimento de Sistemas', $user->habilitacoes);
        $this->assertSame(User::ROLE_ESTUDANTE, $user->fresh()->role);
    }

    public function test_registration_requires_student_details(): void
    {
        $response = $this->post('/register', [
            'name' => 'Ana Macuácua',
            'email' => 'ana@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors(['nacionalidade', 'bi', 'student_id', 'curso', 'contacto', 'habilitacoes', 'regime']);
        $this->assertGuest();
    }
}
