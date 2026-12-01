<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicacao extends Model
{
    protected $table = 'medicacoes';
    protected $guarded = [];

    protected $casts = ['data_inicio' => 'date', 'data_fim' => 'date'];
    public function adolescente() { return $this->belongsTo(Utilizador::class, 'adolescente_id'); }
    public function horarios() { return $this->hasMany(HorarioMedicacao::class, 'medicacao_id'); }
    public function tomas() { return $this->hasMany(Toma::class, 'medicacao_id'); }

    public function gerarTomas(\Carbon\Carbon $dia): void
    {
        $dia = $dia->copy()->startOfDay();
        if ($dia->lt($this->data_inicio->copy()->startOfDay())) return;
        if ($this->data_fim && $dia->gt($this->data_fim->copy()->startOfDay())) return;
        foreach ($this->horarios as $h) {
            $prevista = $dia->copy()->setTimeFromTimeString($h->hora);
            Toma::firstOrCreate(['medicacao_id' => $this->id, 'prevista_para' => $prevista], ['estado' => 'pendente']);
        }
    }
}
