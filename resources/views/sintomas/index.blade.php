@extends('layouts.app')
@section('conteudo')
<h1>Sinais e sintomas – {{ $adolescente->nome }}</h1>
<table><tr><th>Data</th><th>Sintomas</th><th>Possíveis causas</th><th>Notas</th></tr>
@forelse($registos as $s)<tr><td>{{ $s->data_hora->format('d/m/Y H:i') }}</td><td>{{ $s->sintomas }}</td><td>{{ $s->possiveis_causas }}</td><td>{{ $s->notas }}</td></tr>
@empty<tr><td colspan="4">Sem registos.</td></tr>@endforelse</table>
@endsection
