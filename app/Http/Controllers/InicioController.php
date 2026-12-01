<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use App\Support\Acesso;
use Illuminate\Http\Request;
use App\Models\{Toma, Evento, Crise, Ligacao};

class InicioController extends Controller
{
    public function index(Request $r)
    {
        $u = $r->user();
        if ($u->tipo === 'adolescente') {
            $proxToma = Toma::whereHas('medicacao', fn ($q) => $q->where('adolescente_id', $u->id))
                ->where('estado', 'pendente')->where('prevista_para', '>=', now()->subHours(12))
                ->orderBy('prevista_para')->first();
            $proxEvento = Evento::where('adolescente_id', $u->id)->where('inicio', '>=', now())->orderBy('inicio')->first();
            $ultima = Crise::where('adolescente_id', $u->id)->orderByDesc('data_hora')->first();
            $dias = $ultima ? (int) $ultima->data_hora->diffInDays(now()) : null;
            return view('inicio', compact('u', 'proxToma', 'proxEvento', 'dias') + ['jovens' => collect()]);
        }
        $jovens = $u->adolescentes()->get();
        $pendentes = Ligacao::with('adolescente')->where('membro_id', $u->id)->where('estado', 'pendente')->get();
        return view('inicio', compact('u', 'jovens', 'pendentes') + ['proxToma' => null, 'proxEvento' => null, 'dias' => null]);
    }
}
