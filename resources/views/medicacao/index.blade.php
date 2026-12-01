@extends('layouts.app')
@section('conteudo')
<h1>Medicação – {{ $adolescente->nome }}</h1>
<h3>Tomas de hoje</h3>
<table>@forelse($tomas as $t)<tr><td>{{ $t->prevista_para->format('H:i') }}</td><td>{{ $t->medicacao->nome }} {{ $t->medicacao->dose }}</td><td>{{ $t->estado }}</td>
<td>@if($podeConfirmar && $t->estado==='pendente')
<form method="POST" action="{{ route('tomas.confirmar',$t) }}" style="display:inline">@csrf<input type="hidden" name="resultado" value="tomada"><button>Tomei</button></form>
<form method="POST" action="{{ route('tomas.confirmar',$t) }}" style="display:inline">@csrf<input type="hidden" name="resultado" value="falhada"><button>Não tomei</button></form>@endif</td></tr>
@empty<tr><td>Sem tomas hoje.</td></tr>@endforelse</table>
<h3>Medicamentos</h3>@foreach($medicacoes as $m)<p>{{ $m->nome }} {{ $m->dose }} – {{ $m->horarios->pluck('hora')->map(fn($h)=>substr($h,0,5))->implode(', ') }} @if(!is_null($m->stock))(stock {{ $m->stock }})@endif</p>@endforeach
@if($podeProgramar)
<h3>Adicionar medicamento</h3>
<form method="POST" action="{{ route('medicacoes.store',$adolescente) }}">@csrf
<label>Nome</label><input name="nome" required><label>Dose</label><input name="dose">
<label>Início</label><input type="date" name="data_inicio" required><label>Fim</label><input type="date" name="data_fim">
<label>Stock</label><input type="number" name="stock" min="0"><label>Alerta de stock</label><input type="number" name="alerta_stock" min="0" value="5">
<label>Horários</label><input type="time" name="horarios[]" required><input type="time" name="horarios[]"><input type="time" name="horarios[]">
<button>Guardar</button></form>
@endif
@endsection
