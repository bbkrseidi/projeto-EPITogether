@extends('layouts.app')
@section('conteudo')
<h1>{{ $adolescente->nome }} ({{ $idade }} anos)</h1>
<ul>
@if($pode['registarCrise'])<li><a href="{{ route('crises.create',$adolescente) }}">Registar crise</a></li>@endif
@if($pode['verCrises'])<li><a href="{{ route('crises.index',$adolescente) }}">Histórico de crises</a></li>@endif
@if($pode['registarSintomas'])<li><a href="{{ route('sintomas.create',$adolescente) }}">Registar sinais e sintomas</a></li>@endif
@if($pode['verSintomas'])<li><a href="{{ route('sintomas.index',$adolescente) }}">Histórico de sinais e sintomas</a></li>@endif
<li><a href="{{ route('calendario.index',$adolescente) }}">Calendário</a></li>
@if($pode['verMedicacao'])<li><a href="{{ route('medicacao.index',$adolescente) }}">Medicação</a></li>@endif
</ul>
@endsection
