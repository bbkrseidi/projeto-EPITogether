<?php

namespace App\Policies;

use App\Models\Utilizador;
use App\Models\Ligacao;
use App\Models\Toma;
use App\Support\Acesso;

class TomaPolicy
{
    public function confirmar(Utilizador $user, Toma $toma): bool
    {
        return Acesso::pode($user, $toma->medicacao->adolescente, 'confirmar_toma');
    }
}
