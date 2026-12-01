@extends('layouts.app')
@section('conteudo')
<h1>Crises – {{ $adolescente->nome }}</h1>
<table><tr><th>Data</th><th>Duração (s)</th><th>Tipo</th><th>Consciência</th><th>Vídeo</th></tr>
@forelse($crises as $c)<tr><td>{{ $c->data_hora->format('d/m/Y H:i') }}</td><td>{{ $c->duracao_segundos }}</td><td>{{ $c->tipo_movimento }}</td><td>{{ $c->estado_consciencia }}</td>
<td>@if($podeVideo)@foreach($c->videos as $v)<a href="{{ route('videos.show',$v) }}">ver</a> @endforeach @endif</td></tr>
@empty<tr><td colspan="5">Sem registos.</td></tr>@endforelse</table>
@endsection
