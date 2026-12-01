<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SinalSintoma extends Model
{
    protected $table = 'sinais_sintomas';
    protected $guarded = [];

    protected $casts = ['data_hora' => 'datetime'];
    public function autor() { return $this->belongsTo(Utilizador::class, 'autor_id'); }
}
