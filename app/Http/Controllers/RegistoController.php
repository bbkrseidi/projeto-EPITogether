<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use App\Support\Acesso;
use Illuminate\Http\Request;
use App\Models\Ligacao;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class RegistoController extends Controller
{
    public function create() { return view('auth.registo'); }

    public function store(Request $r)
    {
        $d = $r->validate([
            'nome' => 'required|max:120',
            'email' => 'required|email|max:160|unique:utilizadores,email',
            'password' => 'required|min:8|confirmed',
            'tipo' => 'required|in:adolescente,pais,saude,educacao',
            'data_nascimento' => 'required_if:tipo,adolescente|nullable|date|before:today',
            'telefone' => 'nullable|max:20',
            'email_jovem' => 'nullable|email',
            'instituicao' => 'nullable|max:160',
            'relacao' => 'nullable|max:60',
        ]);
        $u = Utilizador::create(Arr::only($d, ['nome', 'email', 'password', 'tipo', 'data_nascimento', 'telefone']));
        if ($u->tipo !== 'adolescente' && !empty($d['email_jovem'])) {
            Ligacao::pedir($u, $d['email_jovem'], $d['relacao'] ?? null, $d['instituicao'] ?? null);
        }
        Auth::login($u);
        return redirect()->route('inicio');
    }
}
