<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CadastroProfessor extends Model
{
    protected $table = 'cadastros_professores';

    protected $fillable = [
        'nome',
        'profissao',
        'email',
        'telefone',
        'cpf',
        'modalidade',
        'especialidades',
        'biografia',
        'horario_trabalho',
        'foto',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'especialidades' => 'array',
        ];
    }
}
