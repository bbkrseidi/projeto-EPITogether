@extends('layouts.app')
@section('conteudo')
<h1>Olá, {{ $u->nome }}</h1>
@if($u->tipo==='adolescente')
<p><a class="sos" href="{{ route('crises.create',[$u,'sos'=>1]) }}">SOS – Estou com uma crise</a></p>
<p>Dias sem crise: <strong>{{ $dias ?? '—' }}</strong></p>
<h3>Próxima toma</h3>
@if($proxToma)<p>{{ $proxToma->medicacao->nome }} – {{ $proxToma->prevista_para->format('d/m H:i') }}</p>
<form method="POST" action="{{ route('tomas.confirmar',$proxToma) }}" style="display:inline">@csrf<input type="hidden" name="resultado" value="tomada"><button>Tomei</button></form>
<form method="POST" action="{{ route('tomas.confirmar',$proxToma) }}" style="display:inline">@csrf<input type="hidden" name="resultado" value="falhada"><button>Não tomei</button></form>
@else<p>Sem tomas pendentes.</p>@endif
<h3>Próxima consulta/exame</h3>
@if($proxEvento)<p><a href="{{ route('eventos.show',$proxEvento) }}">{{ $proxEvento->titulo }}</a> – {{ $proxEvento->inicio->format('d/m H:i') }}</p>@else<p>Nada agendado.</p>@endif
<p><a href="{{ route('crises.create',$u) }}">Registar crise</a> · <a href="{{ route('sintomas.create',$u) }}">Registar sintomas</a> ·
<a href="{{ route('calendario.index',$u) }}">Calendário</a> · <a href="{{ route('medicacao.index',$u) }}">Medicação</a> ·
<a href="{{ route('crises.index',$u) }}">Histórico</a></p>
@else
<h3>Jovens que acompanha</h3>
@forelse($jovens as $j)<p><a href="{{ route('adolescentes.show',$j) }}">{{ $j->nome }}</a></p>@empty<p>Ainda não tem acessos ativos.</p>@endforelse
@if($pendentes->count())<h3>Pedidos pendentes</h3>@foreach($pendentes as $p)<p>{{ $p->adolescente->nome }} – a aguardar aprovação</p>@endforeach @endif
<p><a href="{{ route('pedidos.create') }}">Pedir acesso a um jovem</a></p>
@endif
@endsection
