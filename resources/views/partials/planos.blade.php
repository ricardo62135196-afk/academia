@php
$planos = [
  [
    'nome' => 'Sete 1', 'freq' => '1 dia por semana', 'preco' => '59,90',
    'info' => 'Adaptação com musculação leve, 60 minutos por treino.',
    'modalidades' => ['Musculação'],
    'inclui' => ['Avaliação física de boas-vindas', 'Ficha de treino montada por um professor', 'Acompanhamento no salão de musculação'],
  ],
  [
    'nome' => 'Sete 2', 'freq' => '2 dias por semana', 'preco' => '89,90',
    'info' => 'Divisão A/B: superiores e inferiores, 75 minutos por treino.',
    'modalidades' => ['Musculação', 'Funcional'],
    'inclui' => ['Tudo do plano Sete 1', 'Aulas coletivas de Funcional', 'Reavaliação física a cada 3 meses'],
  ],
  [
    'nome' => 'Sete 3', 'freq' => '3 dias por semana', 'preco' => '119,90',
    'info' => 'Divisão A/B/C com cardio no final, 90 minutos por treino.',
    'modalidades' => ['Musculação', 'Funcional', 'Pilates', 'Spinning'],
    'inclui' => ['Tudo do plano Sete 2', 'Aulas de Pilates e Spinning incluídas', 'Reavaliação física todo mês'],
  ],
];
$logado = $logado ?? false;
$planoAtualId = $planoAtualId ?? auth()->user()?->plano_id;
$somentePlano = $somentePlano ?? false;

if ($somentePlano && $planoAtualId !== null) {
  $planos = array_filter(
    $planos,
    fn (array $plano, int $indice): bool => $indice + 1 === $planoAtualId,
    ARRAY_FILTER_USE_BOTH
  );
}
@endphp
@error('plano_id')
  <p class="erro-campo" role="alert">{{ $message }}</p>
@enderror
<div class="planos" id="planos">
  @foreach ($planos as $i => $p)
    @php($planoId = $i + 1)
    <article class="plano {{ $planoAtualId === $planoId ? 'selecionado' : '' }}">
      <h3>{{ $p['nome'] }}</h3>
      @if ($planoAtualId === $planoId)
        <p class="plano-atual">Seu plano atual</p>
      @endif
      <p>{{ $p['freq'] }}</p>
      <p class="preco">R$ {{ $p['preco'] }}<small>/mês</small></p>
      @if ($logado)<p class="info">{{ $p['info'] }}</p>@endif
      <p class="rotulo">Modalidades incluídas</p>
      <ul class="chips">
        @foreach ($p['modalidades'] as $m)<li>{{ $m }}</li>@endforeach
      </ul>
      <p class="rotulo">O que está incluso</p>
      <ul class="beneficios">
        @foreach ($p['inclui'] as $item)<li>{{ $item }}</li>@endforeach
      </ul>
      @if ($logado)
        <form method="POST" action="{{ route('meu-objetivo.plano.store') }}">
          @csrf
          <button class="btn cheio" type="submit" name="plano_id" value="{{ $planoId }}"
                  @disabled($planoAtualId === $planoId)>
            {{ $planoAtualId === $planoId ? 'Plano selecionado' : 'Escolher este plano' }}
          </button>
        </form>
        @if ($planoAtualId === $planoId)
          <a class="btn ciano" href="{{ url('/atendimento') . '?plano=' . $planoId . '#pagamento' }}">Gerar pagamento</a>
        @endif
      @else
        <a class="btn cheio" href="{{ url('/login') . '?plano=' . $planoId }}">Entrar para escolher</a>
      @endif
    </article>
  @endforeach
</div>
