<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    protected $table = 'comentarios';
    protected $guarded = [];

    public function autor() { return $this->belongsTo(Utilizador::class, 'autor_id'); }
}
