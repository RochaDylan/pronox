<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\Prediction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prediction>
 */
class PredictionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'game_id' => Game::factory(),
            'home_score' => $this->faker->numberBetween(0, 4),
            'away_score' => $this->faker->numberBetween(0, 4),
            'points' => null,
        ];
    }
}
