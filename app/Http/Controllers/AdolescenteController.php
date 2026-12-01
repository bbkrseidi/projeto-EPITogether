<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use App\Support\Acesso;
use Illuminate\Http\Request;

class AdolescenteController extends Controller
{
    public function show(Request $r, Utilizador $adolescente)
    {
        $u = $r->user();
        abort_unless(Acesso::verCalendario($u, $adolescente), 403);
        $pode = [
            'registarCrise' => Acesso::registarCrise($u, $adolescente),
            'verCrises' => Acesso::verCrises($u, $adolescente),
            'registarSintomas' => Acesso::registarSintomas($u, $adolescente),
            'verSintomas' => Acesso::verSintomas($u, $adolescente),
            'verMedicacao' => Acesso::verMedicacao($u, $adolescente),
        ];
        $idade = Acesso::idade($adolescente);
        return view('adolescentes.show', compact('adolescente', 'pode', 'idade'));
    }
}
