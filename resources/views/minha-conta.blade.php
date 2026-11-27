@extends('layouts.painel')
@section('titulo', 'Minha Conta')
@section('pagina')
<section class="bloco">
  <h2>Informações pessoais</h2>
  @if (session('sucesso'))
    <div class="alerta sucesso" role="status">{{ session('sucesso') }}</div>
  @endif
  <form method="POST" action="{{ route('minha-conta.update') }}">
    @csrf
    @method('PUT')
    <label>Nome completo<input type="text" value="{{ auth()->user()->name }}" readonly></label>
    <label>E-mail<input type="email" value="{{ auth()->user()->email }}" readonly></label>
    <label>Telefone<input type="tel" value="{{ auth()->user()->telefone ?? 'Não informado' }}" readonly></label>
    <label>Data de nascimento<input type="date" name="data_nascimento" value="{{ old('data_nascimento', auth()->user()->data_nascimento?->format('Y-m-d')) }}"></label>
    @error('data_nascimento')
      <p class="erro-campo">{{ $message }}</p>
    @enderror
    <button class="btn cheio" type="submit">Salvar alterações</button>
  </form>
</section>
@if (auth()->user()->role === 'professor')
  <section class="bloco">
    <h2>Informações profissionais</h2>
    @if ($professor)
      <p><strong>Status do perfil:</strong> {{ $professor->ativo ? 'Aprovado e visível no site' : 'Aguardando aprovação' }}</p>
      <p><strong>Profissão:</strong> {{ $professor->profissao ?: 'Não informada' }}</p>
      <p><strong>CPF:</strong> {{ $professor->cpf ?: 'Não informado' }}</p>
      <p><strong>Modalidade:</strong> {{ $professor->modalidade ?: 'Não informada' }}</p>
      <p><strong>Horário de trabalho:</strong> {{ $professor->horario_trabalho ?: 'Não informado' }}</p>
      <h3>Especialidades</h3>
      @if ($professor->especialidades)
        <ul>
          @foreach ($professor->especialidades as $especialidade)
            <li>{{ $especialidade }}</li>
          @endforeach
        </ul>
      @else
        <p>Não informadas</p>
      @endif
      <h3>Biografia</h3>
      <p>{{ $professor->biografia ?: 'Não informada' }}</p>
    @else
      <p>Nenhum perfil profissional está vinculado a esta conta. Entre em contato com a academia.</p>
    @endif
  </section>
@endif
@endsection
