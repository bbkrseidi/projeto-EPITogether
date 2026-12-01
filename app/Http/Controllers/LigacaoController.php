<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use App\Support\Acesso;
use Illuminate\Http\Request;
use App\Models\Ligacao;

class LigacaoController extends Controller
{
    public function create()
    {
        abort_unless(in_array(auth()->user()->tipo, ['pais', 'saude', 'educacao'], true), 403);
        return view('perfil.pedido');
    }

    public function store(Request $r)
    {
        abort_unless(in_array($r->user()->tipo, ['pais', 'saude', 'educacao'], true), 403);
        $d = $r->validate(['email_jovem' => 'required|email', 'relacao' => 'nullable|max:60', 'instituicao' => 'nullable|max:160']);
        Ligacao::pedir($r->user(), $d['email_jovem'], $d['relacao'] ?? null, $d['instituicao'] ?? null);
        return redirect()->route('perfil')->with('status', 'Pedido enviado. Fica pendente até ser validado.');
    }

    public function update(Request $r, Ligacao $ligacao)
    {
        $d = $r->validate(['decisao' => 'required|in:aprovar,recusar,revogar']);
        abort_unless(Acesso::podeDecidir($r->user(), $ligacao), 403);
        $a = $ligacao->adolescente;
        if ($d['decisao'] === 'aprovar') {
            abort_unless($ligacao->estado === 'pendente', 422);
            $ligacao->estado = 'ativa';
            if (Acesso::titular($a) === 'pais') $ligacao->consentimento_pais = true;
            else $ligacao->consentimento_adolescente = true;
        } elseif ($d['decisao'] === 'recusar') {
            abort_unless($ligacao->estado === 'pendente', 422);
            $ligacao->estado = 'recusada';
        } else {
            $ligacao->estado = 'revogada';
            $ligacao->consentimento_pais = false;
            $ligacao->consentimento_adolescente = false;
        }
        $ligacao->save();
        return $r->wantsJson() ? response()->json($ligacao) : back()->with('status', 'Decisão registada.');
    }
}
