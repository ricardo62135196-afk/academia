@extends('layouts.app')
@section('titulo', 'Entrar')
@section('conteudo')
<div class="auth">
  <div class="caixa {{ request('aba') === 'professor' ? 'caixa-ampla' : '' }}">
    <a class="logo" href="{{ url('/') }}">Academia <span>Sete</span></a>
    <p id="planoEscolhido" class="destaque" hidden></p>
    <div class="abas" role="tablist">
      <button type="button" role="tab" data-aba="login">Login</button>
      <button type="button" role="tab" data-aba="cadastro">Cadastro aluno</button>
      <button type="button" role="tab" data-aba="professor">Cadastro professor</button>
    </div>
    @if (session('sucesso_professor'))
      <div class="alerta sucesso" role="status">{{ session('sucesso_professor') }}</div>
    @endif
    @if ($errors->any())
      <div class="alerta erro" role="alert">
        <ul>
          @foreach ($errors->all() as $mensagem)
            <li>{{ $mensagem }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    <form data-painel="login" method="POST" action="{{ route('login.store') }}">
      @csrf
      <label>E-mail<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
      @error('email')
        <p class="erro-campo">{{ $message }}</p>
      @enderror
      <label>Senha<input type="password" name="password" required autocomplete="current-password"></label>
      @error('password')
        <p class="erro-campo">{{ $message }}</p>
      @enderror
      <button class="btn cheio" type="submit">Entrar</button>
    </form>
    <form data-painel="cadastro" method="POST" action="{{ route('cadastro.store') }}" hidden>
      @csrf
      <label>Nome completo<input type="text" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name"></label>
      @error('name')
        <p class="erro-campo">{{ $message }}</p>
      @enderror
      <label>E-mail<input type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email"></label>
      @error('email')
        <p class="erro-campo">{{ $message }}</p>
      @enderror
      <label>Telefone<input type="tel" name="telefone" value="{{ old('telefone') }}" required maxlength="20" autocomplete="tel"></label>
      @error('telefone')
        <p class="erro-campo">{{ $message }}</p>
      @enderror
      <label>Senha<input type="password" name="password" required minlength="8" maxlength="255" autocomplete="new-password"></label>
      @error('password')
        <p class="erro-campo">{{ $message }}</p>
      @enderror
      <button class="btn cheio" type="submit">Criar conta</button>
    </form>
    <form data-painel="professor" method="POST" action="{{ route('cadastro.professor.store') }}" enctype="multipart/form-data" hidden>
      @csrf
      <div class="duas-colunas">
        <label>Nome completo<input type="text" name="nome" value="{{ old('nome') }}" required maxlength="255" autocomplete="name"></label>
        <label>Profissão<input type="text" name="profissao" value="{{ old('profissao') }}" maxlength="255"></label>
      </div>
      @error('nome')<p class="erro-campo">{{ $message }}</p>@enderror
      @error('profissao')<p class="erro-campo">{{ $message }}</p>@enderror

      <div class="duas-colunas">
        <label>E-mail<input type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email"></label>
        <label>Telefone<input type="tel" name="telefone" value="{{ old('telefone') }}" maxlength="255" autocomplete="tel"></label>
      </div>
      @error('email')<p class="erro-campo">{{ $message }}</p>@enderror
      @error('telefone')<p class="erro-campo">{{ $message }}</p>@enderror

      <div class="duas-colunas">
        <label>Senha<input type="password" name="password" required minlength="8" maxlength="255" autocomplete="new-password"></label>
        <label>Confirme a senha<input type="password" name="password_confirmation" required minlength="8" maxlength="255" autocomplete="new-password"></label>
      </div>
      @error('password')<p class="erro-campo">{{ $message }}</p>@enderror

      <div class="duas-colunas">
        <label>CPF<input type="text" name="cpf" value="{{ old('cpf') }}" inputmode="numeric" maxlength="14" placeholder="000.000.000-00" required></label>
        <label>Modalidade
          <select name="modalidade" required>
            <option value="">Escolha...</option>
            @foreach (config('academia.modalidades') as $modalidade)
              <option value="{{ $modalidade }}" @selected(old('modalidade') === $modalidade)>{{ $modalidade }}</option>
            @endforeach
          </select>
        </label>
      </div>
      @error('cpf')<p class="erro-campo">{{ $message }}</p>@enderror
      @error('modalidade')<p class="erro-campo">{{ $message }}</p>@enderror

      <label>Horário de trabalho<input type="text" name="horario_trabalho" value="{{ old('horario_trabalho') }}" maxlength="100" placeholder="Ex.: Segunda a sexta, 08:00 às 16:00" required></label>
      @error('horario_trabalho')<p class="erro-campo">{{ $message }}</p>@enderror

      <label>Especialidades <small>(uma por linha)</small><textarea name="especialidades" rows="3" required>{{ old('especialidades') }}</textarea></label>
      @error('especialidades')<p class="erro-campo">{{ $message }}</p>@enderror

      <label>Biografia<textarea name="biografia" rows="5" maxlength="1000" required>{{ old('biografia') }}</textarea></label>
      @error('biografia')<p class="erro-campo">{{ $message }}</p>@enderror

      <label>Foto do professor<input type="file" name="foto" accept="image/jpeg,image/png,image/webp"></label>
      @error('foto')<p class="erro-campo">{{ $message }}</p>@enderror
      <input type="hidden" name="ativo" value="0">
      <button class="btn cheio" type="submit">Enviar cadastro de professor</button>
    </form>
  </div>
</div>
@endsection
