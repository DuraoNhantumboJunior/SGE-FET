<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Credencial extends Model
{
    protected $table = 'credenciais';

    protected $fillable = [
        'user_id',
        'diretor',
        'idade',
        'data_emissao_bi',
        'local_recolha',
        'motivo',
        'comprovativo_inscricao_path',
        'status'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
