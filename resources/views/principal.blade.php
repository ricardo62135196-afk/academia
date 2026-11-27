@extends('layouts.painel')
@section('titulo', 'Principal')
@section('pagina')
@if (session('sucesso'))
    <div class="alerta sucesso" role="status">{{ session('sucesso') }}</div>
@endif
<p>Escolha um único plano. Se selecionar outro, ele substituirá o atual. Quer conhecer as atividades? <a class="destaque" href="{{ url('/modalidades') }}">Veja nossas modalidades</a>.</p>
@include('partials.planos', ['logado' => true])
@endsection
