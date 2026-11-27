<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfessorRequest;
use App\Models\CadastroProfessor;
use App\Models\Professor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ProfessorCadastroController extends Controller
{
    public function store(ProfessorRequest $request): RedirectResponse
    {
        $validado = $request->validated();
        $foto = $request->hasFile('foto')
            ? $this->salvarFoto($request->file('foto'))
            : config('academia.foto_padrao');

        $usuario = DB::transaction(function () use ($validado, $foto): User {
            $usuario = User::query()->create([
                'name' => $validado['nome'],
                'email' => $validado['email'],
                'telefone' => $validado['telefone'] ?? null,
                'password' => $validado['password'],
                'role' => 'professor',
            ]);

            CadastroProfessor::query()->create([
                'nome' => $validado['nome'],
                'profissao' => $validado['profissao'] ?? null,
                'email' => $validado['email'],
                'telefone' => $validado['telefone'] ?? null,
                'cpf' => $validado['cpf'],
                'modalidade' => $validado['modalidade'],
                'especialidades' => $validado['especialidades'],
                'biografia' => $validado['biografia'],
                'horario_trabalho' => $validado['horario_trabalho'],
                'foto' => $foto,
                'status' => 'pendente',
            ]);

            Professor::query()->create([
                'nome' => $validado['nome'],
                'profissao' => $validado['profissao'] ?? null,
                'email' => $validado['email'],
                'telefone' => $validado['telefone'] ?? null,
                'cpf' => $validado['cpf'],
                'modalidade' => $validado['modalidade'],
                'especialidades' => $validado['especialidades'],
                'biografia' => $validado['biografia'],
                'horario_trabalho' => $validado['horario_trabalho'],
                'foto' => $foto,
                'ativo' => false,
                'user_id' => $usuario->id,
            ]);

            return $usuario;
        });

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect('/principal')
            ->with('sucesso', 'Conta criada. Seu perfil de professor aguarda aprovação.');
    }

    private function salvarFoto(UploadedFile $arquivo): string
    {
        $caminho = $arquivo->storePublicly('professores', 'public');

        if ($caminho === false) {
            throw new RuntimeException('Não foi possível salvar a foto do professor.');
        }

        return $caminho;
    }
}
