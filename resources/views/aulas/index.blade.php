<div>
    <!-- No surplus words or unnecessary actions. - Marcus Aurelius -->
</div>
@extends('layouts.painel')
@section('titulo', 'Aulas')
@section('pagina')
@if (session('sucesso'))
  <div class="alerta sucesso" role="status">{{ session('sucesso') }}</div>
@endif
@error('aula')
  <div class="alerta erro" role="alert">{{ $message }}</div>
@enderror

<div class="admin-topo">
  <p>Consulte as próximas aulas e acompanhe as vagas disponíveis.</p>
  @can('create-classes')
    <a class="btn cheio" href="{{ route('aulas.create') }}">Criar aula</a>
  @endcan
</div>

@if (auth()->user()->role === 'professor' && ! auth()->user()->can('create-classes'))
  <p class="dica">A criação de aulas estará disponível após a aprovação do seu perfil pela academia.</p>
@endif

@if ($aulas->isEmpty())
  <p class="dica">Não há próximas aulas publicadas.</p>
@else
  <div class="aulas-lista">
    @foreach ($aulas as $aula)
      @php
        $inscrito = auth()->user()->role === 'aluno' && $aula->alunos->isNotEmpty();
        $vagasEsgotadas = $aula->alunos_count >= $aula->vagas;
      @endphp
      <article class="aula-card">
        <div>
          <span class="etiqueta">{{ $aula->modalidade }}</span>
          <h2>{{ $aula->titulo }}</h2>
          <p><strong>Professor:</strong> {{ $aula->professor->nome }}</p>
          <p><strong>Quando:</strong> {{ $aula->inicio_em->format('d/m/Y \à\s H:i') }}</p>
          <p><strong>Duração:</strong> {{ $aula->duracao_minutos }} minutos</p>
          <p><strong>Vagas:</strong> {{ $aula->alunos_count }} de {{ $aula->vagas }} ocupadas</p>
          @if ($aula->descricao)
            <p>{{ $aula->descricao }}</p>
          @endif
        </div>
        @if (auth()->user()->role === 'aluno')
          @if ($inscrito)
            <span class="status ativo">Inscrito</span>
          @elseif ($vagasEsgotadas)
            <button class="btn" type="button" disabled>Sem vagas</button>
          @else
            <form method="POST" action="{{ route('aulas.enroll', $aula) }}">
              @csrf
              <button class="btn cheio" type="submit">Inscrever-se</button>
            </form>
          @endif
        @endif
      </article>
    @endforeach
  </div>
@endif
@endsection
