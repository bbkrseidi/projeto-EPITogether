<?php

namespace Database\Factories;

use App\Models\Toma;
use Illuminate\Database\Eloquent\Factories\Factory;

class TomaFactory extends Factory
{
    protected $model = Toma::class;

    public function definition(): array
    {
        return [
            'medicacao_id' => \App\Models\Medicacao::factory(),
            'prevista_para' => now(),
            'estado' => 'pendente',
        ];
    }
}
