<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaEvento extends Model
{
    protected $table = 'notas_evento';
    protected $guarded = [];
    const UPDATED_AT = null;

    public function autor() { return $this->belongsTo(Utilizador::class, 'autor_id'); }
}
