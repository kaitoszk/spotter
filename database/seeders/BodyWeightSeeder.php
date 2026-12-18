<?php

namespace Database\Seeders;

use App\Models\BodyWeight;
use Illuminate\Database\Seeder;

class BodyWeightSeeder extends Seeder
{
    /**
     * 今日から過去28日分を、1日1件ずつ作る。
     */
    public function run(): void
    {
        for ($daysAgo = 27; $daysAgo >= 0; $daysAgo--) {
            BodyWeight::factory()->create([
                'measured_on' => today()->subDays($daysAgo)->format('Y-m-d'),
            ]);
        }
    }
}
