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
@endsection
