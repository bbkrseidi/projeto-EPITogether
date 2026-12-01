<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Utilizador extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'utilizadores';
    protected $guarded = [];
    protected $hidden = ['password'];
    protected $rememberTokenName = '';

    protected function casts(): array
    {
        return ['password' => 'hashed', 'data_nascimento' => 'date'];
    }

    public function adolescentes()
    {
        return self::whereIn('id', Ligacao::where('membro_id', $this->id)
            ->where('estado', 'ativa')->pluck('adolescente_id'));
    }
}
