<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use App\Support\Acesso;
use Illuminate\Http\Request;
use App\Models\SinalSintoma;

class SinalSintomaController extends Controller
{
    public function index(Request $r, Utilizador $adolescente)
    {
        abort_unless(Acesso::verSintomas($r->user(), $adolescente), 403);
        $registos = SinalSintoma::where('adolescente_id', $adolescente->id)->orderByDesc('data_hora')->get();
        return $r->wantsJson() ? response()->json($registos) : view('sintomas.index', compact('adolescente', 'registos'));
    }

    public function create(Request $r, Utilizador $adolescente)
    {
        abort_unless(Acesso::registarSintomas($r->user(), $adolescente), 403);
        return view('sintomas.create', compact('adolescente'));
    }

    public function store(Request $r, Utilizador $adolescente)
    {
        $u = $r->user();
        abort_unless(Acesso::registarSintomas($u, $adolescente), 403);
        $d = $r->validate([
            'data_hora' => 'required|date|before_or_equal:now',
            'sintomas' => 'required|max:255',
            'possiveis_causas' => 'nullable|max:255',
            'notas' => 'nullable|string',
        ]);
        $s = SinalSintoma::create($d + ['adolescente_id' => $adolescente->id, 'autor_id' => $u->id]);
        if ($r->wantsJson()) return response()->json($s, 201);
        $destino = Acesso::verSintomas($u, $adolescente) ? route('sintomas.index', $adolescente) : route('adolescentes.show', $adolescente);
        return redirect($destino)->with('status', 'Registo guardado.');
    }
}
