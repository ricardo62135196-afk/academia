<?php

use App\Http\Controllers\AcademiaController;
use App\Http\Controllers\AulaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlunosController;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\ProfessorAdminController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MinhaContaController;
use App\Http\Controllers\ProfessorCadastroController;
use App\Http\Controllers\PlanoController;

Route::get('/alunos', [AlunosController::class, 'index'])->middleware('auth')->name('alunos.index');
Route::post('/alunos', [AlunosController::class, 'store'])->middleware('auth')->name('alunos.store');
Route::post('/cadastro', [RegisterController::class, 'store'])->name('cadastro.store');
Route::post('/cadastro-professor', [ProfessorCadastroController::class, 'store'])->name('cadastro.professor.store');
Route::post('/meu-objetivo/plano', [PlanoController::class, 'store'])
    ->middleware('auth')
    ->name('meu-objetivo.plano.store');
Route::middleware('auth')->prefix('aulas')->name('aulas.')->controller(AulaController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/nova', 'create')->middleware('can:create-classes')->name('create');
    Route::post('/', 'store')->middleware('can:create-classes')->name('store');
    Route::post('/{aula}/inscricoes', 'enroll')->middleware('can:enroll-classes')->name('enroll');
});
Route::post('/logout', LogoutController::class)->middleware('auth')->name('logout');
Route::post('/login', LoginController::class)->middleware('throttle:6,1')->name('login.store');
Route::redirect('/professores/cadastrar', '/admin/professores')->name('professores.create');

Route::view('/', 'inicio');
Route::view('/login', 'auth')->name('login');
Route::view('/principal', 'principal')->middleware('auth');
Route::view('/modalidades', 'modalidades')->middleware('auth');
Route::view('/professores', 'professores');
Route::view('/professores/{id}', 'professor')->whereNumber('id');
Route::view('/meu-objetivo', 'meu-objetivo')->middleware('auth')->name('meu-objetivo');
Route::view('/dicas-de-treino', 'dicas-de-treino')->middleware('auth');
Route::view('/atendimento', 'atendimento')->middleware('auth');
Route::view('/opcoes', 'opcoes')->middleware('auth');
Route::get('/minha-conta', [MinhaContaController::class, 'index'])
    ->middleware('auth')
    ->name('minha-conta');
Route::put('/minha-conta', [MinhaContaController::class, 'update'])
    ->middleware('auth')
    ->name('minha-conta.update');
Route::view('/notificacoes', 'notificacoes')->middleware('auth');
Route::view('/mural', 'mural')->middleware('auth');

Route::get('/api/modalidades', [AcademiaController::class, 'modalidades']);
Route::get('/api/modalidades/{id}', [AcademiaController::class, 'modalidade'])->whereNumber('id');
Route::get('/api/modalidades/{id}/horarios', [AcademiaController::class, 'horarios'])->whereNumber('id');
Route::get('/api/professores', [AcademiaController::class, 'professores']);
Route::get('/api/professores/{id}', [AcademiaController::class, 'professor'])->whereNumber('id');
Route::get('/api/planos', [AcademiaController::class, 'planos']);
Route::get('/api/planos/{id}', [AcademiaController::class, 'plano'])->whereNumber('id');

Route::get('/imc', [App\Http\Controllers\ImcController::class, 'index'])->middleware('auth')->name('imc.index');
Route::post('/imc', [App\Http\Controllers\ImcController::class, 'calcularImc'])->middleware('auth')->name('imc.calcularImc');

Route::get('/agendamento', [AgendamentoController::class, 'index'])->middleware('auth')->name('agendamento.index');
Route::post('/agendamento', [AgendamentoController::class, 'store'])->middleware('auth')->name('agendamento.store');

Route::view('/contato', 'contato')->name('contato');

Route::get('/contato', [ContatoController::class, 'index'])->name('contato.index');
Route::post('/contato', [ContatoController::class, 'enviar'])->name('contato.enviar');

Route::prefix('admin/professores')->name('admin.professores.')->controller(ProfessorAdminController::class)->middleware(['auth', 'can:manage-professors'])->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/novo', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{id}/editar', 'edit')->whereNumber('id')->name('edit');
    Route::put('/{id}', 'update')->whereNumber('id')->name('update');
    Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');
});
