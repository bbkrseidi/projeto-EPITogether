<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ligacao extends Model
{
    protected $table = 'ligacoes';
    protected $guarded = [];

    public function adolescente() { return $this->belongsTo(Utilizador::class, 'adolescente_id'); }
    public function membro() { return $this->belongsTo(Utilizador::class, 'membro_id'); }

    public static function pedir(Utilizador $membro, string $emailJovem, ?string $relacao = null, ?string $instituicao = null): ?self
    {
        $jovem = Utilizador::where('email', $emailJovem)->where('tipo', 'adolescente')->first();
        if (!$jovem) return null;
        $tipo = ['pais' => 'familia', 'saude' => 'saude', 'educacao' => 'escola'][$membro->tipo] ?? null;
        if (!$tipo) return null;
        return self::firstOrCreate(
            ['adolescente_id' => $jovem->id, 'membro_id' => $membro->id],
            ['estado' => 'pendente', 'tipo_acesso' => $tipo, 'relacao' => $relacao,
             'instituicao' => $instituicao, 'pedido_por' => $membro->id]
        );
    }
}
