<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use App\Support\Acesso;
use Illuminate\Http\Request;
use App\Models\Evento;
use Carbon\Carbon;

class CalendarioController extends Controller
{
    public function index(Request $r, Utilizador $adolescente)
    {
        $u = $r->user();
        abort_unless(Acesso::verCalendario($u, $adolescente), 403);
        $mes = Carbon::parse($r->query('mes', now()->format('Y-m-01')))->startOfMonth();
        $eventos = Evento::where('adolescente_id', $adolescente->id)
            ->whereBetween('inicio', [$mes, $mes->copy()->endOfMonth()])->orderBy('inicio')->get();
        $proximos = Evento::where('adolescente_id', $adolescente->id)->where('inicio', '>=', now())->orderBy('inicio')->limit(5)->get();
        if ($r->wantsJson()) return response()->json($eventos);
        $podeProgramar = Acesso::programar($u, $adolescente);
        return view('calendario.index', compact('adolescente', 'mes', 'eventos', 'proximos', 'podeProgramar'));
    }
}
