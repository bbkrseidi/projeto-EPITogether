<?php

namespace Database\Factories;

use App\Models\Medicacao;
use Illuminate\Database\Eloquent\Factories\Factory;

class MedicacaoFactory extends Factory
{
    protected $model = Medicacao::class;

    public function definition(): array
    {
        return [
            'adolescente_id' => \App\Models\Utilizador::factory()->adolescente(),
            'criado_por' => \App\Models\Utilizador::factory(),
            'nome' => 'Levetiracetam',
            'dose' => '500 mg',
            'data_inicio' => now()->toDateString(),
        ];
    }
}
