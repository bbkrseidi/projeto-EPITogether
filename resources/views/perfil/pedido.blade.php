@extends('layouts.app')
@section('conteudo')
<h1>Pedir acesso a um jovem</h1>
<form method="POST" action="{{ route('pedidos.store') }}">@csrf
<label>Email do jovem</label><input type="email" name="email_jovem" required>
<label>Relação</label><input name="relacao"><label>Instituição</label><input name="instituicao">
<button>Enviar pedido</button></form>
@endsection
