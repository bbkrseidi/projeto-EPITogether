<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'eventos';
    protected $guarded = [];

    protected $casts = ['inicio' => 'datetime', 'fim' => 'datetime'];
    public function adolescente() { return $this->belongsTo(Utilizador::class, 'adolescente_id'); }
    public function notas() { return $this->hasMany(NotaEvento::class, 'evento_id'); }
    public function confirmacoes() { return $this->hasMany(Confirmacao::class, 'evento_id'); }
}
