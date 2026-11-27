<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MinhaContaController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'data_nascimento' => ['nullable', 'date', 'before:today'],
        ]);

        $request->user()->update($dados);

        return redirect()
            ->route('minha-conta')
            ->with('sucesso', 'Data de nascimento atualizada.');
    }
}
