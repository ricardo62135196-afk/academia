<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;

class Aula extends Model
{
    protected $fillable = [
        'professor_id',
        'titulo',
        'modalidade',
        'descricao',
        'inicio_em',
        'duracao_minutos',
        'vagas',
    ];

    protected function casts(): array
    {
        return [
            'inicio_em' => 'datetime',
        ];
    }

    public function professor(): BelongsTo
    {
        return $this->belongsTo(Professor::class);
    }

    public function alunos(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'aula_inscricoes')
            ->withTimestamps();
    }
}
