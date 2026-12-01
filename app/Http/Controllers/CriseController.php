<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use App\Support\Acesso;
use Illuminate\Http\Request;
use App\Models\{Crise, VideoCrise};
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class CriseController extends Controller
{
    public function index(Request $r, Utilizador $adolescente)
    {
        abort_unless(Acesso::verCrises($r->user(), $adolescente), 403);
        $crises = Crise::with('videos')->where('adolescente_id', $adolescente->id)->orderByDesc('data_hora')->get();
        if ($r->wantsJson()) return response()->json($crises);
        $podeVideo = Acesso::verVideo($r->user(), $adolescente);
        return view('crises.index', compact('adolescente', 'crises', 'podeVideo'));
    }

    public function create(Request $r, Utilizador $adolescente)
    {
        abort_unless(Acesso::registarCrise($r->user(), $adolescente), 403);
        $podeVideo = Acesso::anexarVideo($r->user(), $adolescente);
        $escola = $r->user()->tipo === 'educacao';
        return view('crises.create', compact('adolescente', 'podeVideo', 'escola'));
    }

    public function store(Request $r, Utilizador $adolescente)
    {
        $u = $r->user();
        abort_unless(Acesso::registarCrise($u, $adolescente), 403);
        $d = $r->validate([
            'data_hora' => 'required|date|before_or_equal:now',
            'duracao_segundos' => 'nullable|integer|min:0',
            'tipo_movimento' => 'required|max:120',
            'estado_consciencia' => 'nullable|in:consciente,confuso,inconsciente',
            'outras_manifestacoes' => 'nullable|string',
            'possiveis_causas' => 'nullable|string',
            'local' => 'nullable|max:120',
            'atividade' => 'nullable|max:120',
            'observacoes' => 'nullable|string',
            'depois_da_crise' => 'nullable|max:160',
            'recuperacao_minutos' => 'nullable|integer|min:0',
            'familia_avisada_em' => 'nullable|date',
            'video' => 'nullable|file|mimetypes:video/*|max:102400',
        ]);
        if ($r->hasFile('video')) abort_unless(Acesso::anexarVideo($u, $adolescente), 403);
        $crise = Crise::create(Arr::except($d, ['video']) + ['adolescente_id' => $adolescente->id, 'autor_id' => $u->id]);
        if ($r->hasFile('video')) {
            $f = $r->file('video');
            VideoCrise::create([
                'crise_id' => $crise->id, 'autor_id' => $u->id,
                'caminho' => $f->store('videos'), 'tamanho_mb' => round($f->getSize() / 1048576, 2),
            ]);
        }
        if ($r->wantsJson()) return response()->json($crise, 201);
        $destino = Acesso::verCrises($u, $adolescente) ? route('crises.index', $adolescente) : route('adolescentes.show', $adolescente);
        return redirect($destino)->with('status', 'Crise guardada.');
    }

    public function video(Request $r, VideoCrise $video)
    {
        $adolescente = Crise::findOrFail($video->crise_id)->adolescente_id;
        abort_unless(Acesso::verVideo($r->user(), Utilizador::findOrFail($adolescente)), 403);
        return Storage::download($video->caminho);
    }
}
