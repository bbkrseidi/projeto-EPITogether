<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Crise extends Model
{
    protected $table = 'crises';
    protected $guarded = [];

    protected $casts = ['data_hora' => 'datetime', 'familia_avisada_em' => 'datetime'];
    public function videos() { return $this->hasMany(VideoCrise::class, 'crise_id'); }
    public function autor() { return $this->belongsTo(Utilizador::class, 'autor_id'); }
}
