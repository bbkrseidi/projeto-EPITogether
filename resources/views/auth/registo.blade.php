@extends('layouts.app')
@section('conteudo')
<h1>Criar conta</h1>
<form method="POST" action="{{ route('registo.store') }}">@csrf
<label>Perfil</label><select name="tipo">
@foreach(['adolescente'=>'Adolescente','pais'=>'Pais / cuidador','saude'=>'Profissional de saúde','educacao'=>'Profissional de educação'] as $v=>$t)
<option value="{{ $v }}" @selected(old('tipo')===$v)>{{ $t }}</option>@endforeach</select>
<label>Nome</label><input name="nome" value="{{ old('nome') }}" required>
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
<label>Palavra-passe</label><input type="password" name="password" required>
<label>Confirmar palavra-passe</label><input type="password" name="password_confirmation" required>
<label>Data de nascimento (obrigatória para adolescentes)</label><input type="date" name="data_nascimento" value="{{ old('data_nascimento') }}">
<label>Telefone</label><input name="telefone" value="{{ old('telefone') }}">
<hr><p>Pais, saúde e escola: email do jovem a acompanhar (o pedido fica pendente até ser validado).</p>
<label>Email do jovem</label><input type="email" name="email_jovem" value="{{ old('email_jovem') }}">
<label>Relação (ex.: mãe, enfermeira)</label><input name="relacao" value="{{ old('relacao') }}">
<label>Instituição</label><input name="instituicao" value="{{ old('instituicao') }}">
<button>Criar conta</button></form>
@endsection
