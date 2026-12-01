<?php

namespace App\Policies;

use App\Models\Utilizador;
use App\Models\Ligacao;
use App\Models\Toma;
use App\Support\Acesso;

class LigacaoPolicy
{
    public function decidir(Utilizador $user, Ligacao $ligacao): bool
    {
        return Acesso::podeDecidir($user, $ligacao->adolescente);
    }
}
