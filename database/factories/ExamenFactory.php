<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\examen>
 */
class ExamenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "code_module"=>"M".fake()->unique()->numberBetween(100, 999),
            "titre_module"=>fake()->sentence(3),
            "filiere"=>fake()->randomElement([
                'Développement Web',
                'Réseaux',
                'Gestion'
            ]),
            "type"=>fake()->randomElement([
                'théorique',
                'pratique',
                'synthèse'
            ]),
            "duree"=>fake()->numberBetween(100,150),
            'date_examen'=>fake()->dateTimeBetween('1+ week','3+ months')->format('Y-m-d'),
        ];
    }
}
