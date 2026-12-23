<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\Workout;
use App\Models\WorkoutSet;
use Illuminate\Database\Seeder;

class WorkoutSeeder extends Seeder
{
    /**
     * 直近4週間分を、3日おきに1件ずつ（計10件）作る。セットは登録済みの種目を使う。
     */
    public function run(): void
    {
        $exercises = Exercise::all();

        for ($daysAgo = 27; $daysAgo >= 0; $daysAgo -= 3) {
            $workout = Workout::factory()->create([
                'performed_on' => today()->subDays($daysAgo)->format('Y-m-d'),
            ]);

            WorkoutSet::factory()
                ->count(fake()->numberBetween(3, 5))
                ->recycle($exercises)
                ->for($workout)
                ->create();
        }
    }
}
