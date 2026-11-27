<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MinhaContaController extends Controller
{
    public function index(Request $request): View
    {
        $usuario = $request->user();
        $professor = null;

        if ($usuario->role === 'professor') {
            $usuario->load('professor');
            $professor = $usuario->professor;
        }

        return view('minha-conta', [
            'professor' => $professor,
        ]);
    }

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
