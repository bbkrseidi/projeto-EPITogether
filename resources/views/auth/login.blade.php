@extends('layouts.app')
@section('conteudo')
<h1>Entrar</h1>
<form method="POST" action="{{ route('login.post') }}">@csrf
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
<label>Palavra-passe</label><input type="password" name="password" required>
<button>Entrar</button></form>
<p><a href="{{ route('registo') }}">Criar conta</a> · <a href="{{ route('senha.esqueci') }}">Recuperar palavra-passe</a></p>
@endsection
