<?php

namespace App\Support;

use App\Models\Ligacao;
use App\Models\Utilizador;
use Carbon\Carbon;

class Acesso
{
    public const IDADE_LIMITE = 16;

    public static function idade(Utilizador $a): int
    {
        return $a->data_nascimento ? Carbon::parse($a->data_nascimento)->age : 0;
    }

    public static function titular(Utilizador $a): string
    {
        return self::idade($a) >= self::IDADE_LIMITE ? 'adolescente' : 'pais';
    }

    public static function ligacaoAtiva(Utilizador $u, Utilizador $a): ?Ligacao
    {
        return Ligacao::where('adolescente_id', $a->id)->where('membro_id', $u->id)
            ->where('estado', 'ativa')->first();
    }

    public static function papel(Utilizador $u, Utilizador $a): ?string
    {
        if ((int) $u->id === (int) $a->id) return 'adolescente';
        $l = self::ligacaoAtiva($u, $a);
        if (!$l) return null;
        if ($u->tipo === 'educacao') {
            $ok = self::titular($a) === 'pais' ? $l->consentimento_pais : $l->consentimento_adolescente;
            return $ok ? 'educacao' : null;
        }
        return in_array($u->tipo, ['pais', 'saude'], true) ? $u->tipo : null;
    }

    private static function pode(Utilizador $u, Utilizador $a, array $papeis): bool
    {
        $p = self::papel($u, $a);
        return $p !== null && in_array($p, $papeis, true);
    }

    public static function registarCrise(Utilizador $u, Utilizador $a): bool { return self::pode($u, $a, ['adolescente', 'pais', 'educacao']); }
    public static function verCrises(Utilizador $u, Utilizador $a): bool { return self::pode($u, $a, ['adolescente', 'pais', 'saude']); }
    public static function anexarVideo(Utilizador $u, Utilizador $a): bool { return self::pode($u, $a, ['pais', 'educacao']); }
    public static function verVideo(Utilizador $u, Utilizador $a): bool { return self::pode($u, $a, ['adolescente', 'pais', 'saude']); }
    public static function registarSintomas(Utilizador $u, Utilizador $a): bool { return self::pode($u, $a, ['adolescente', 'pais', 'educacao']); }
    public static function verSintomas(Utilizador $u, Utilizador $a): bool { return self::pode($u, $a, ['adolescente', 'pais', 'saude']); }
    public static function verCalendario(Utilizador $u, Utilizador $a): bool { return self::pode($u, $a, ['adolescente', 'pais', 'saude', 'educacao']); }
    public static function verMedicacao(Utilizador $u, Utilizador $a): bool { return self::pode($u, $a, ['adolescente', 'pais', 'saude']); }
    public static function programar(Utilizador $u, Utilizador $a): bool { return self::pode($u, $a, ['adolescente', 'pais', 'saude']); }
    public static function notasEvento(Utilizador $u, Utilizador $a): bool { return self::pode($u, $a, ['adolescente', 'pais', 'saude']); }
    public static function confirmar(Utilizador $u, Utilizador $a): bool { return self::pode($u, $a, ['adolescente', 'pais']); }

    public static function podeDecidir(Utilizador $u, Ligacao $l): bool
    {
        $a = $l->adolescente;
        if ($l->tipo_acesso === 'familia' && !Ligacao::where('adolescente_id', $a->id)
            ->where('tipo_acesso', 'familia')->where('estado', 'ativa')->exists()) {
            return (int) $u->id === (int) $a->id;
        }
        if (self::titular($a) === 'pais') {
            $lu = self::ligacaoAtiva($u, $a);
            return $u->tipo === 'pais' && $lu && $lu->tipo_acesso === 'familia';
        }
        return (int) $u->id === (int) $a->id;
    }
}
