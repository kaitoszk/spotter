<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\Workout;
use App\Models\WorkoutSet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersonalRecordTest extends TestCase
{
    use RefreshDatabase;

    private function createSet(Exercise $exercise, Workout|string $workout, string $weightKg, int $reps): WorkoutSet
    {
        if (is_string($workout)) {
            $workout = Workout::factory()->create(['performed_on' => $workout]);
        }

        return WorkoutSet::factory()->for($workout)->for($exercise)->create([
            'weight_kg' => $weightKg,
            'reps' => $reps,
        ]);
    }

    public function test_index_shows_message_when_empty(): void
    {
        $this->get(route('personal-records.index'))
            ->assertOk()
            ->assertSee('まだ記録がありません');
    }

    public function test_index_shows_one_row_per_exercise_with_max_weight(): void
    {
        $bench = Exercise::factory()->create(['name' => 'ベンチプレス']);
        $this->createSet($bench, '2026-12-01', '50', 10);
        $this->createSet($bench, '2026-12-05', '70', 3);
        $this->createSet($bench, '2026-12-08', '60', 8);

        $response = $this->get(route('personal-records.index'));

        $response->assertOk();
        $response->assertSeeInOrder(['ベンチプレス', '70.00 kg', '<td>3</td>', '2026-12-05'], false);
        $response->assertDontSee('50.00 kg');
        $response->assertDontSee('60.00 kg');
        $response->assertDontSee('まだ記録がありません');
    }

    public function test_max_weight_is_compared_as_number(): void
    {
        $squat = Exercise::factory()->create(['name' => 'スクワット']);
        $this->createSet($squat, '2026-12-01', '60', 5);
        $this->createSet($squat, '2026-12-02', '100', 1);

        $this->get(route('personal-records.index'))
            ->assertOk()
            ->assertSee('100.00 kg')
            ->assertDontSee('60.00 kg');
    }

    public function test_earliest_day_wins_when_weight_is_same(): void
    {
        $bench = Exercise::factory()->create(['name' => 'ベンチプレス']);
        // 登録順と日付順を逆にして、日付で選んでいることを確かめる
        $this->createSet($bench, '2026-12-02', '60', 8);
        $this->createSet($bench, '2026-12-01', '60', 5);

        $this->get(route('personal-records.index'))
            ->assertOk()
            ->assertSee('2026-12-01')
            ->assertSee('<td>5</td>', false)
            ->assertDontSee('2026-12-02')
            ->assertDontSee('<td>8</td>', false);
    }

    public function test_smaller_id_wins_when_day_and_weight_are_same(): void
    {
        $bench = Exercise::factory()->create(['name' => 'ベンチプレス']);
        $workout = Workout::factory()->create(['performed_on' => '2026-12-01']);
        $this->createSet($bench, $workout, '60', 5);
        $this->createSet($bench, $workout, '60', 8);
        // 同じ日の別のワークアウトでも id の小さい方を選ぶ
        $this->createSet($bench, '2026-12-01', '60', 10);

        $this->get(route('personal-records.index'))
            ->assertOk()
            ->assertSee('<td>5</td>', false)
            ->assertDontSee('<td>8</td>', false)
            ->assertDontSee('<td>10</td>', false);
    }

    public function test_zero_weight_is_shown_as_bodyweight(): void
    {
        $pushUp = Exercise::factory()->create(['name' => '腕立て伏せ']);
        $this->createSet($pushUp, '2026-12-01', '0', 20);

        $this->get(route('personal-records.index'))
            ->assertOk()
            ->assertSeeInOrder(['腕立て伏せ', '自重', '<td>20</td>'], false)
            ->assertDontSee('0.00 kg');
    }

    public function test_exercise_without_sets_is_not_shown(): void
    {
        $bench = Exercise::factory()->create(['name' => 'ベンチプレス']);
        Exercise::factory()->create(['name' => 'スクワット']);
        $this->createSet($bench, '2026-12-01', '60', 5);

        $this->get(route('personal-records.index'))
            ->assertOk()
            ->assertSee('ベンチプレス')
            ->assertDontSee('スクワット');
    }

    public function test_rows_are_ordered_by_exercise_name(): void
    {
        $bench = Exercise::factory()->create(['name' => 'ベンチプレス']);
        $squat = Exercise::factory()->create(['name' => 'スクワット']);
        $this->createSet($bench, '2026-12-01', '60', 5);
        $this->createSet($squat, '2026-12-01', '80', 5);

        $this->get(route('personal-records.index'))
            ->assertOk()
            ->assertSeeInOrder(['スクワット', 'ベンチプレス']);
    }

    public function test_achieved_date_links_to_workout(): void
    {
        $bench = Exercise::factory()->create(['name' => 'ベンチプレス']);
        $set = $this->createSet($bench, '2026-12-01', '60', 5);

        $this->get(route('personal-records.index'))
            ->assertOk()
            ->assertSee('<a href="'.route('workouts.show', $set->workout_id).'">2026-12-01</a>', false);
    }

    public function test_nav_has_link_to_index(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<a href="'.route('personal-records.index').'">自己ベスト</a>', false);
    }
}
