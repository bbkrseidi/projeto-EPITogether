@extends('layouts.app')
@section('conteudo')
<h1>Calendário – {{ $adolescente->nome }}</h1>
<p><a href="?mes={{ $mes->copy()->subMonth()->format('Y-m-01') }}">«</a> {{ $mes->translatedFormat('F Y') }} <a href="?mes={{ $mes->copy()->addMonth()->format('Y-m-01') }}">»</a></p>
<table>@forelse($eventos as $e)<tr><td>{{ $e->inicio->format('d/m H:i') }}</td><td><a href="{{ route('eventos.show',$e) }}">{{ $e->titulo }}</a></td><td>{{ $e->tipo }}</td></tr>
@empty<tr><td>Sem eventos neste mês.</td></tr>@endforelse</table>
<h3>Próximos eventos</h3>@foreach($proximos as $e)<p>{{ $e->inicio->format('d/m H:i') }} – {{ $e->titulo }}</p>@endforeach
@if($podeProgramar)
<h3>Novo evento</h3>
<form method="POST" action="{{ route('eventos.store',$adolescente) }}">@csrf
<label>Tipo</label><select name="tipo"><option>consulta</option><option>exame</option><option>outro</option></select>
<label>Título</label><input name="titulo" required>
<label>Início</label><input type="datetime-local" name="inicio" required>
<label>Fim</label><input type="datetime-local" name="fim">
<label>Local</label><input name="local"><label>Profissional</label><input name="profissional">
<button>Criar</button></form>
@endif
@endsection
