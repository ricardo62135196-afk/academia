<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlanoController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'plano_id' => ['required', 'integer', Rule::in([1, 2, 3])],
        ], [
            'plano_id.required' => 'Escolha um plano.',
            'plano_id.integer' => 'Escolha um plano válido.',
            'plano_id.in' => 'Escolha um dos planos disponíveis.',
        ]);

        $request->user()->update([
            'plano_id' => (int) $dados['plano_id'],
        ]);

        return redirect()
            ->route('meu-objetivo')
            ->with('sucesso', 'Plano Sete '.$dados['plano_id'].' escolhido.');
    }
}
