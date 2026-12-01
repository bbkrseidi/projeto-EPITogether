<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use App\Support\Acesso;
use Illuminate\Http\Request;
use App\Models\{Evento, NotaEvento, Confirmacao, Comentario};

class EventoController extends Controller
{
    public function store(Request $r, Utilizador $adolescente)
    {
        $u = $r->user();
        abort_unless(Acesso::programar($u, $adolescente), 403);
        $d = $r->validate([
            'tipo' => 'required|in:consulta,exame,outro',
            'titulo' => 'required|max:160',
            'inicio' => 'required|date',
            'fim' => 'nullable|date|after_or_equal:inicio',
            'local' => 'nullable|max:160',
            'profissional' => 'nullable|max:120',
        ]);
        $e = Evento::create($d + ['adolescente_id' => $adolescente->id, 'criado_por' => $u->id]);
        return $r->wantsJson() ? response()->json($e, 201) : redirect()->route('eventos.show', $e);
    }

    public function show(Request $r, Evento $evento)
    {
        $u = $r->user();
        $a = $evento->adolescente;
        abort_unless(Acesso::verCalendario($u, $a), 403);
        $notas = Acesso::notasEvento($u, $a) ? $evento->notas()->with('autor')->get() : collect();
        $comentarios = Comentario::with('autor')->where('comentavel_type', 'evento')->where('comentavel_id', $evento->id)->get();
        $pode = ['nota' => Acesso::notasEvento($u, $a), 'confirmar' => Acesso::confirmar($u, $a)];
        return view('calendario.evento', compact('evento', 'a', 'notas', 'comentarios', 'pode'));
    }

    public function nota(Request $r, Evento $evento)
    {
        abort_unless(Acesso::notasEvento($r->user(), $evento->adolescente), 403);
        $d = $r->validate(['texto' => 'required|string']);
        $n = NotaEvento::create(['evento_id' => $evento->id, 'autor_id' => $r->user()->id, 'texto' => $d['texto']]);
        return $r->wantsJson() ? response()->json($n, 201) : back()->with('status', 'Nota guardada.');
    }

    public function confirmar(Request $r, Evento $evento)
    {
        abort_unless(Acesso::confirmar($r->user(), $evento->adolescente), 403);
        $c = Confirmacao::updateOrCreate(
            ['evento_id' => $evento->id, 'utilizador_id' => $r->user()->id],
            ['realizado' => $r->boolean('realizado', true), 'confirmado_em' => now()]
        );
        return $r->wantsJson() ? response()->json($c) : back()->with('status', 'Confirmação registada.');
    }
}
