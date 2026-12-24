<?php

namespace Tests\Feature;

use App\Models\BodyWeight;
use App\Models\Workout;
use App\Models\WorkoutSet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_returns_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Spotter');
        $response->assertSee('ホーム');
    }

    public function test_home_shows_empty_messages_and_create_links_without_records(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('まだ記録がありません');
        $response->assertSee(route('body-weights.create'));
        $response->assertSee(route('workouts.create'));
        $response->assertSee('今週のトレーニング: 0 回');
    }

    public function test_home_shows_only_latest_body_weight(): void
    {
        BodyWeight::factory()->create(['measured_on' => '2026-12-20', 'weight_kg' => '71.0']);
        BodyWeight::factory()->create(['measured_on' => '2026-12-24', 'weight_kg' => '70.5']);

        $response = $this->get(route('home'));

        $response->assertSee('2026-12-24 70.5 kg');
        $response->assertDontSee('71.0 kg');
        $response->assertDontSee(route('body-weights.create'));
    }

    public function test_home_shows_three_recent_workouts_with_set_count_and_link(): void
    {
        Workout::factory()->create(['performed_on' => '2026-12-01', 'memo' => '4件目のメモ']);
        Workout::factory()->create(['performed_on' => '2026-12-10', 'memo' => '3件目のメモ']);
        $second = Workout::factory()->create(['performed_on' => '2026-12-15', 'memo' => '2件目のメモ']);
        $latest = Workout::factory()->create(['performed_on' => '2026-12-20', 'memo' => '1件目のメモ']);
        WorkoutSet::factory()->count(4)->for($latest)->create();

        $response = $this->get(route('home'));

        $response->assertSeeInOrder(['1件目のメモ', '<td>4</td>', '2件目のメモ', '3件目のメモ'], false);
        $response->assertDontSee('4件目のメモ');
        $response->assertSee(route('workouts.show', $latest));
        $response->assertSee(route('workouts.show', $second));
        $response->assertDontSee(route('workouts.create'));
    }

    public function test_home_orders_same_day_workouts_by_newest_first(): void
    {
        Workout::factory()->create(['performed_on' => '2026-12-20', 'memo' => '先に記録']);
        Workout::factory()->create(['performed_on' => '2026-12-20', 'memo' => '後で記録']);

        $response = $this->get(route('home'));

        $response->assertSeeInOrder(['後で記録', '先に記録']);
    }

    public function test_weekly_count_starts_on_monday(): void
    {
        $this->travelTo('2026-12-23 12:00:00');

        Workout::factory()->create(['performed_on' => '2026-12-20']);
        Workout::factory()->create(['performed_on' => '2026-12-21']);
        Workout::factory()->create(['performed_on' => '2026-12-23']);

        $response = $this->get(route('home'));

        $response->assertSee('今週のトレーニング: 2 回');
    }
}
