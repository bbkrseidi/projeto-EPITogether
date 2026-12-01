<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use App\Support\Acesso;
use Illuminate\Http\Request;
use App\Models\{Crise, SinalSintoma, Evento, Comentario};

class ComentarioController extends Controller
{
    public function store(Request $r)
    {
        $d = $r->validate(['tipo' => 'required|in:crise,sinal_sintoma,evento', 'id' => 'required|integer', 'texto' => 'required|string']);
        $u = $r->user();
        $reg = match ($d['tipo']) {
            'crise' => Crise::findOrFail($d['id']),
            'sinal_sintoma' => SinalSintoma::findOrFail($d['id']),
            'evento' => Evento::findOrFail($d['id']),
        };
        $a = Utilizador::findOrFail($reg->adolescente_id);
        $pode = match ($d['tipo']) {
            'crise' => Acesso::verCrises($u, $a),
            'sinal_sintoma' => Acesso::verSintomas($u, $a),
            'evento' => Acesso::verCalendario($u, $a),
        };
        abort_unless($pode, 403);
        $c = Comentario::create([
            'adolescente_id' => $a->id, 'autor_id' => $u->id, 'comentavel_type' => $d['tipo'],
            'comentavel_id' => $d['id'], 'texto' => $d['texto'],
        ]);
        return $r->wantsJson() ? response()->json($c, 201) : back()->with('status', 'Comentário guardado.');
    }
}
