<?php

namespace Database\Factories;

use App\Models\Workout;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Workout>
 */
class WorkoutFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'performed_on' => fake()->dateTimeBetween('-1 year', 'today')->format('Y-m-d'),
            'memo' => fake()->optional()->randomElement(['調子が良かった', '軽めに調整', '睡眠不足で重く感じた']),
        ];
    }
}
