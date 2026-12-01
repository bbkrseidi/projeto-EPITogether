@extends('layouts.app')
@section('conteudo')
<h1>Registar sinais e sintomas – {{ $adolescente->nome }}</h1>
<form method="POST" action="{{ route('sintomas.store',$adolescente) }}">@csrf
<label>Data e hora</label><input type="datetime-local" name="data_hora" value="{{ old('data_hora', now()->format('Y-m-d\TH:i')) }}" required>
<label>Sintomas</label><input name="sintomas" value="{{ old('sintomas') }}" required>
<label>Possíveis causas</label><input name="possiveis_causas" value="{{ old('possiveis_causas') }}">
<label>Notas</label><textarea name="notas">{{ old('notas') }}</textarea>
<button>Guardar</button></form>
@endsection
