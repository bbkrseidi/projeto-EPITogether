@extends('layouts.app')
@section('conteudo')
<h1>{{ $evento->titulo }}</h1>
<p>{{ $evento->tipo }} · {{ $evento->inicio->format('d/m/Y H:i') }} · {{ $evento->local }} · {{ $evento->profissional }}</p>
@if($pode['confirmar'])<form method="POST" action="{{ route('eventos.confirmar',$evento) }}">@csrf<input type="hidden" name="realizado" value="1"><button>Confirmar realização</button></form>@endif
@if($pode['nota'])
<h3>Notas</h3>@foreach($notas as $n)<p><strong>{{ $n->autor->nome }}:</strong> {{ $n->texto }}</p>@endforeach
<form method="POST" action="{{ route('eventos.notas',$evento) }}">@csrf<textarea name="texto" required></textarea><button>Guardar nota</button></form>
@endif
<h3>Comentários</h3>@foreach($comentarios as $c)<p><strong>{{ $c->autor->nome }}:</strong> {{ $c->texto }}</p>@endforeach
<form method="POST" action="{{ route('comentarios.store') }}">@csrf<input type="hidden" name="tipo" value="evento"><input type="hidden" name="id" value="{{ $evento->id }}">
<textarea name="texto" required></textarea><button>Comentar</button></form>
@endsection
