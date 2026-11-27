<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAulaRequest;
use App\Models\Aula;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AulaController extends Controller
{
    public function index(Request $request): View
    {
        $usuario = $request->user();
        $consulta = Aula::query()
            ->with('professor')
            ->withCount('alunos')
            ->where('inicio_em', '>=', now())
            ->orderBy('inicio_em');

        if ($usuario->role === 'aluno') {
            $consulta->with([
                'alunos' => fn (BelongsToMany $query): BelongsToMany => $query->whereKey($usuario->id),
            ]);
        }

        return view('aulas.index', [
            'aulas' => $consulta->get(),
        ]);
    }

    public function create(): View
    {
        return view('aulas.create', [
            'modalidades' => config('academia.modalidades'),
        ]);
    }

    public function store(StoreAulaRequest $request): RedirectResponse
    {
        $professor = $request->user()->professor()->firstOrFail();
        $dados = $request->validated();

        $professor->aulas()->create($dados);

        return redirect()
            ->route('aulas.index')
            ->with('sucesso', 'Aula criada e publicada.');
    }

    public function enroll(Request $request, Aula $aula): RedirectResponse
    {
        $usuario = $request->user();

        DB::transaction(function () use ($aula, $usuario): void {
            $aulaBloqueada = Aula::query()
                ->lockForUpdate()
                ->findOrFail($aula->id);

            if ($aulaBloqueada->inicio_em->isPast()) {
                throw ValidationException::withMessages([
                    'aula' => 'Não é possível se inscrever em uma aula que já começou.',
                ]);
            }

            if ($aulaBloqueada->alunos()->whereKey($usuario->id)->exists()) {
                throw ValidationException::withMessages([
                    'aula' => 'Você já está inscrito nesta aula.',
                ]);
            }

            if ($aulaBloqueada->alunos()->count() >= $aulaBloqueada->vagas) {
                throw ValidationException::withMessages([
                    'aula' => 'As vagas desta aula já foram preenchidas.',
                ]);
            }

            $aulaBloqueada->alunos()->attach($usuario->id);
        });

        return redirect()
            ->route('aulas.index')
            ->with('sucesso', "Inscrição confirmada para a aula {$aula->titulo}.");
    }
}
