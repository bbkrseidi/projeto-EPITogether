<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use App\Support\Acesso;
use Illuminate\Http\Request;
use App\Models\Toma;

class TomaController extends Controller
{
    public function confirmar(Request $r, Toma $toma)
    {
        $u = $r->user();
        abort_unless(Acesso::confirmar($u, $toma->medicacao->adolescente), 403);
        if ($toma->estado !== 'pendente') {
            $quem = Utilizador::find($toma->confirmada_por);
            return response()->json(['mensagem' => 'Toma já confirmada.', 'por' => $quem?->nome, 'em' => $toma->confirmada_em], 409);
        }
        $d = $r->validate(['resultado' => 'nullable|in:tomada,falhada']);
        $toma->update(['estado' => $d['resultado'] ?? 'tomada', 'confirmada_por' => $u->id, 'confirmada_em' => now()]);
        return $r->wantsJson() ? response()->json($toma) : back()->with('status', 'Toma registada.');
    }
}
