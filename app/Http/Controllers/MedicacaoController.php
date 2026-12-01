<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use App\Support\Acesso;
use Illuminate\Http\Request;
use App\Models\{Medicacao, HorarioMedicacao, Toma};
use Illuminate\Support\Arr;

class MedicacaoController extends Controller
{
    public function index(Request $r, Utilizador $adolescente)
    {
        $u = $r->user();
        abort_unless(Acesso::verMedicacao($u, $adolescente), 403);
        $medicacoes = Medicacao::with('horarios')->where('adolescente_id', $adolescente->id)->get();
        foreach ($medicacoes as $m) $m->gerarTomas(now());
        $tomas = Toma::with('medicacao')->whereIn('medicacao_id', $medicacoes->pluck('id'))
            ->whereDate('prevista_para', now()->toDateString())->orderBy('prevista_para')->get();
        if ($r->wantsJson()) return response()->json($tomas);
        $podeProgramar = Acesso::programar($u, $adolescente);
        $podeConfirmar = Acesso::confirmar($u, $adolescente);
        return view('medicacao.index', compact('adolescente', 'medicacoes', 'tomas', 'podeProgramar', 'podeConfirmar'));
    }

    public function store(Request $r, Utilizador $adolescente)
    {
        $u = $r->user();
        abort_unless(Acesso::programar($u, $adolescente), 403);
        $d = $r->validate([
            'nome' => 'required|max:120', 'dose' => 'nullable|max:60',
            'data_inicio' => 'required|date', 'data_fim' => 'nullable|date|after_or_equal:data_inicio',
            'stock' => 'nullable|integer|min:0', 'alerta_stock' => 'nullable|integer|min:0',
            'horarios' => 'required|array|min:1', 'horarios.*' => 'required|date_format:H:i',
        ]);
        $m = Medicacao::create(Arr::except($d, ['horarios']) + ['adolescente_id' => $adolescente->id, 'criado_por' => $u->id]);
        foreach (array_unique($d['horarios']) as $h) HorarioMedicacao::create(['medicacao_id' => $m->id, 'hora' => $h . ':00']);
        $m->load('horarios')->gerarTomas(now());
        return $r->wantsJson() ? response()->json($m, 201) : redirect()->route('medicacao.index', $adolescente)->with('status', 'Medicamento adicionado.');
    }
}
