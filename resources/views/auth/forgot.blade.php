@extends('layouts.app')
@section('conteudo')
<h1>Recuperar palavra-passe</h1>
<form method="POST" action="{{ route('senha.email') }}">@csrf
<label>Email</label><input type="email" name="email" required><button>Enviar link</button></form>
@endsection
