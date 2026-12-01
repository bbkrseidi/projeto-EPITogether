@extends('layouts.app')
@section('conteudo')
<h1>Perfil</h1>
<form method="POST" action="{{ route('perfil.update') }}">@csrf @method('PATCH')
<label>Nome</label><input name="nome" value="{{ $u->nome }}" required><label>Telefone</label><input name="telefone" value="{{ $u->telefone }}"><button>Guardar</button></form>
<h3>Quem pode ver os meus dados</h3>
@foreach($comoJovem as $l)<p>{{ $l->membro->nome }} ({{ $l->tipo_acesso }}) – {{ $l->estado }}
@if($l->estado==='pendente')<form method="POST" action="{{ route('ligacoes.update',$l) }}" style="display:inline">@csrf @method('PATCH')<input type="hidden" name="decisao" value="aprovar"><button>Aprovar</button></form>
<form method="POST" action="{{ route('ligacoes.update',$l) }}" style="display:inline">@csrf @method('PATCH')<input type="hidden" name="decisao" value="recusar"><button>Recusar</button></form>
@elseif($l->estado==='ativa')<form method="POST" action="{{ route('ligacoes.update',$l) }}" style="display:inline" onsubmit="return confirm('Retirar acesso?')">@csrf @method('PATCH')<input type="hidden" name="decisao" value="revogar"><button>Retirar acesso</button></form>@endif</p>@endforeach
<h3>Jovens que acompanho</h3>
@foreach($comoMembro as $l)<p>{{ $l->adolescente->nome }} ({{ $l->tipo_acesso }}) – {{ $l->estado }}</p>@endforeach
<p><a href="{{ route('perfil.exportar') }}">Exportar os meus dados</a></p>
<h3>Apagar conta</h3>
<form method="POST" action="{{ route('perfil.destroy') }}" onsubmit="return confirm('Apagar a conta e todos os dados?')">@csrf @method('DELETE')
<label>Palavra-passe</label><input type="password" name="password" required><button>Apagar conta</button></form>
@endsection
