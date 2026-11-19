<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'contacto',
    'password',
    'nacionalidade',
    'bi',
    'student_id',
    'curso',
    'habilitacoes',
    'regime'
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Níveis de acesso. 'role' fica fora do Fillable de propósito,
     * para que o registo público não consiga criar administradores.
     */
    public const ROLE_ESTUDANTE = 'estudante';
    public const ROLE_ADMIN = 'admin';

    public const ROLES = [self::ROLE_ESTUDANTE, self::ROLE_ADMIN];

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function credenciais()
    {
        return $this->hasMany(Credencial::class);
    }
}
