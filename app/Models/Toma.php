<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Toma extends Model
{
    protected $table = 'tomas';
    protected $guarded = [];
    public $timestamps = false;

    protected $casts = ['prevista_para' => 'datetime', 'confirmada_em' => 'datetime'];
    public function medicacao() { return $this->belongsTo(Medicacao::class, 'medicacao_id'); }
}
