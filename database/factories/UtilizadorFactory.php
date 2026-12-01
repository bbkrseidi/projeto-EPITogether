<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UtilizadorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'tipo' => 'pais',
            'data_nascimento' => null,
            'telefone' => null,
        ];
    }

    public function adolescente(int $idade = 15): static
    {
        return $this->state(fn () => [
            'tipo' => 'adolescente',
            'data_nascimento' => now()->subYears($idade)->subDays(10)->toDateString(),
        ]);
    }

    public function pais(): static { return $this->state(fn () => ['tipo' => 'pais']); }
    public function saude(): static { return $this->state(fn () => ['tipo' => 'saude']); }
    public function educacao(): static { return $this->state(fn () => ['tipo' => 'educacao']); }
}
