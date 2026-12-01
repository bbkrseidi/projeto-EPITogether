<?php

namespace App\Policies;

use App\Models\Utilizador;
use App\Models\Ligacao;
use App\Models\Toma;
use App\Support\Acesso;

class UtilizadorPolicy
{
    public function registarCrise(Utilizador $user, Utilizador $adolescente): bool
    {
        return Acesso::pode($user, $adolescente, 'registar_crise');
    }

    public function verHistoricoCrises(Utilizador $user, Utilizador $adolescente): bool
    {
        return Acesso::pode($user, $adolescente, 'ver_historico_crises');
    }

    public function registarSintoma(Utilizador $user, Utilizador $adolescente): bool
    {
        return Acesso::pode($user, $adolescente, 'registar_sintoma');
    }

    public function verSintomas(Utilizador $user, Utilizador $adolescente): bool
    {
        return Acesso::pode($user, $adolescente, 'ver_sintomas');
    }

    public function verCalendario(Utilizador $user, Utilizador $adolescente): bool
    {
        return Acesso::pode($user, $adolescente, 'ver_calendario');
    }

    public function programarEvento(Utilizador $user, Utilizador $adolescente): bool
    {
        return Acesso::pode($user, $adolescente, 'programar_evento');
    }
}
