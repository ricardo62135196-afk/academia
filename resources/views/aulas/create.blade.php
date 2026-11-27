<div>
    <!-- I begin to speak only when I am certain what I will say is not better left unsaid. - Cato the Younger -->
</div>
@extends('layouts.painel')
@section('titulo', 'Criar aula')
@section('pagina')
<a class="voltar" href="{{ route('aulas.index') }}">&larr; Voltar para aulas</a>

@if ($errors->any())
  <div class="alerta erro" role="alert">
    <strong>Confira os dados da aula:</strong>
    <ul>
      @foreach ($errors->all() as $mensagem)
        <li>{{ $mensagem }}</li>
      @endforeach
    </ul>
  </div>
@endif

<section class="form-card">
  <form method="POST" action="{{ route('aulas.store') }}">
    @csrf
    <label for="titulo">Nome da aula</label>
    <input id="titulo" name="titulo" value="{{ old('titulo') }}" required maxlength="120">

    <label for="modalidade">Modalidade</label>
    <select id="modalidade" name="modalidade" required>
      <option value="">Escolha...</option>
      @foreach ($modalidades as $modalidade)
        <option value="{{ $modalidade }}" @selected(old('modalidade') === $modalidade)>{{ $modalidade }}</option>
      @endforeach
    </select>

    <label for="descricao">Descrição</label>
    <textarea id="descricao" name="descricao" rows="4" maxlength="1000">{{ old('descricao') }}</textarea>

    <label for="inicio_em">Data e horário</label>
    <input id="inicio_em" type="datetime-local" name="inicio_em" value="{{ old('inicio_em') }}" required>

    <div class="duas-colunas">
      <div>
        <label for="duracao_minutos">Duração (minutos)</label>
        <input id="duracao_minutos" type="number" name="duracao_minutos" min="15" max="180" value="{{ old('duracao_minutos', 60) }}" required>
      </div>
      <div>
        <label for="vagas">Número de vagas</label>
        <input id="vagas" type="number" name="vagas" min="1" max="50" value="{{ old('vagas', 10) }}" required>
      </div>
    </div>

    <button class="btn cheio" type="submit">Publicar aula</button>
  </form>
</section>
@endsection
