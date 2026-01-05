<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Film>
 */
class FilmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->unique()->words(3, true),
            'tahun_rilis' => fake()->year(),
            'durasi_film' => fake()->numberBetween(60, 180),
            'sinopsis' => fake()->paragraph(),
            'poster_path' => 'posters' . fake()->slug() . '.jpg',
        ];
    }
}