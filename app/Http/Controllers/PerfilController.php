<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use App\Support\Acesso;
use Illuminate\Http\Request;
use App\Models\{Ligacao, Crise, SinalSintoma, Evento, Medicacao};
use Illuminate\Support\Facades\{Auth, Hash};

class PerfilController extends Controller
{
    public function show(Request $r)
    {
        $u = $r->user();
        $comoJovem = Ligacao::with('membro')->where('adolescente_id', $u->id)->get();
        $comoMembro = Ligacao::with('adolescente')->where('membro_id', $u->id)->get();
        return view('perfil.show', compact('u', 'comoJovem', 'comoMembro'));
    }

    public function update(Request $r)
    {
        $d = $r->validate(['nome' => 'required|max:120', 'telefone' => 'nullable|max:20']);
        $r->user()->update($d);
        return back()->with('status', 'Perfil atualizado.');
    }

    public function exportar(Request $r)
    {
        $u = $r->user();
        $dados = [
            'utilizador' => $u,
            'ligacoes' => Ligacao::where('adolescente_id', $u->id)->orWhere('membro_id', $u->id)->get(),
            'crises' => Crise::where('adolescente_id', $u->id)->orWhere('autor_id', $u->id)->get(),
            'sinais_sintomas' => SinalSintoma::where('adolescente_id', $u->id)->orWhere('autor_id', $u->id)->get(),
            'eventos' => Evento::where('adolescente_id', $u->id)->get(),
            'medicacoes' => Medicacao::with(['horarios', 'tomas'])->where('adolescente_id', $u->id)->get(),
        ];
        return response()->json($dados)->header('Content-Disposition', 'attachment; filename="epitogether-dados.json"');
    }

    public function destroy(Request $r)
    {
        $r->validate(['password' => 'required']);
        abort_unless(Hash::check($r->password, $r->user()->password), 403);
        $u = $r->user();
        Auth::logout();
        $u->delete();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login')->with('status', 'Conta apagada.');
    }
}
