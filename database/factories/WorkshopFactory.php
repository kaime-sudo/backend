<?php

namespace Database\Factories;

use App\Models\Workshop;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkshopFactory extends Factory
{
    protected $model = Workshop::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'date' => $this->faker->dateTimeBetween('+1 week', '+6 months'),
            'location' => $this->faker->city . ', Côte d’Ivoire',
            'max_participants' => $this->faker->numberBetween(20, 40),
            'language' => 'fr',
            'is_public' => true,
        ];
    }

    public function ufhb(): static
    {
        return $this->state([
            'title' => 'Fresque Publique — UFHB',
            'date' => '2026-02-25 14:00:00',
            'location' => 'UFHB, Amphithéâtre B — Abidjan',
            'max_participants' => 30,
        ]);
    }
}