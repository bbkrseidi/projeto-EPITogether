@extends('layouts.app')
@section('conteudo')
<h1>Registar crise – {{ $adolescente->nome }}</h1>
<form method="POST" action="{{ route('crises.store',$adolescente) }}" enctype="multipart/form-data">@csrf
<h3>1. O que aconteceu</h3>
<label>Data e hora</label><input type="datetime-local" name="data_hora" value="{{ old('data_hora', now()->format('Y-m-d\TH:i')) }}" required>
<label>Duração (segundos)</label><input type="number" name="duracao_segundos" min="0" value="{{ old('duracao_segundos') }}">
<label>Tipo de movimento</label><input name="tipo_movimento" value="{{ old('tipo_movimento') }}" required>
<h3>2. Contexto (opcional)</h3>
<label>Estado de consciência</label><select name="estado_consciencia"><option value="">—</option>
@foreach(['consciente','confuso','inconsciente'] as $e)<option>{{ $e }}</option>@endforeach</select>
<label>Possíveis causas</label><textarea name="possiveis_causas">{{ old('possiveis_causas') }}</textarea>
<label>Local</label><input name="local" value="{{ old('local') }}">
<label>Atividade</label><input name="atividade" value="{{ old('atividade') }}">
<label>Como ficou depois</label><input name="depois_da_crise" value="{{ old('depois_da_crise') }}">
<label>Recuperação (minutos)</label><input type="number" name="recuperacao_minutos" min="0">
@if($escola)<label>Família avisada em</label><input type="datetime-local" name="familia_avisada_em">@endif
<h3>3. Revisão</h3>
<label>Observações</label><textarea name="observacoes">{{ old('observacoes') }}</textarea>
@if($podeVideo)<label>Vídeo (opcional)</label><input type="file" name="video" accept="video/*">@endif
<button>Guardar crise</button></form>
@endsection
