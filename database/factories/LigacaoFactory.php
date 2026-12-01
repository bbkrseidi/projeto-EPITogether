<?php

namespace Database\Factories;

use App\Models\Ligacao;
use Illuminate\Database\Eloquent\Factories\Factory;

class LigacaoFactory extends Factory
{
    protected $model = Ligacao::class;

    public function definition(): array
    {
        return [
            'adolescente_id' => \App\Models\Utilizador::factory()->adolescente(),
            'membro_id' => \App\Models\Utilizador::factory(),
            'estado' => 'ativa',
            'tipo_acesso' => 'familia',
            'consentimento_pais' => false,
            'consentimento_adolescente' => false,
        ];
    }

    public function entre(\App\Models\Utilizador $adolescente, \App\Models\Utilizador $membro, string $tipo): static
    {
        return $this->state([
            'adolescente_id' => $adolescente->id,
            'membro_id' => $membro->id,
            'tipo_acesso' => $tipo,
        ]);
    }

    public function pendente(): static
    {
        return $this->state(['estado' => 'pendente']);
    }
}
