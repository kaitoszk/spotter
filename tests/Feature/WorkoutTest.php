<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\Workout;
use App\Models\WorkoutSet;
use Database\Seeders\ExerciseSeeder;
use Database\Seeders\WorkoutSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WorkoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_workouts_newest_first_with_sets_count(): void
    {
        $old = Workout::factory()->create(['performed_on' => '2026-12-01', 'memo' => '古い日']);
        Workout::factory()->create(['performed_on' => '2026-12-03', 'memo' => '同じ日の1件目']);
        Workout::factory()->create(['performed_on' => '2026-12-03', 'memo' => '同じ日の2件目']);
        Workout::factory()->create(['performed_on' => '2026-12-02', 'memo' => '中間の日']);
        WorkoutSet::factory()->count(3)->for($old)->create();

        $response = $this->get(route('workouts.index'));

        $response->assertOk();
        $response->assertSeeInOrder(['同じ日の2件目', '同じ日の1件目', '中間の日', '古い日', '<td>3</td>'], false);
        $response->assertSee('<a href="'.route('workouts.show', $old).'">2026-12-01</a>', false);
    }

    public function test_index_shows_message_when_empty(): void
    {
        $this->get(route('workouts.index'))
            ->assertOk()
            ->assertSee('まだ記録がありません');
    }

    public function test_nav_has_link_to_index(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('workouts.index').'"', false);
    }

    public function test_create_shows_form_with_today(): void
    {
        $this->get(route('workouts.create'))
            ->assertOk()
            ->assertSee('value="'.today()->format('Y-m-d').'"', false);
    }

    public function test_store_creates_workout_and_redirects_to_show(): void
    {
        $response = $this->post(route('workouts.store'), [
            'performed_on' => '2026-12-01',
            'memo' => '調子が良かった',
        ]);

        $workout = Workout::sole();
        $response->assertRedirect(route('workouts.show', $workout));
        $response->assertSessionHas('status', 'ワークアウトを記録しました');
        // 時刻なしの日付で保存される
        $this->assertDatabaseHas('workouts', ['performed_on' => '2026-12-01', 'memo' => '調子が良かった']);

        $this->followRedirects($response)->assertSee('ワークアウトを記録しました');
    }

    public function test_store_accepts_today_empty_memo_and_same_date(): void
    {
        Workout::factory()->create(['performed_on' => today()]);

        $this->post(route('workouts.store'), ['performed_on' => today()->format('Y-m-d'), 'memo' => ''])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('workouts', 2);
        $this->assertDatabaseHas('workouts', ['performed_on' => today()->format('Y-m-d'), 'memo' => null]);
    }

    public function test_store_accepts_255_characters_memo(): void
    {
        $this->post(route('workouts.store'), ['performed_on' => '2026-12-01', 'memo' => str_repeat('あ', 255)])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('workouts', 1);
    }

    /**
     * @return array<string, array{array<string, string>, string, string}>
     */
    public static function invalidInputProvider(): array
    {
        return [
            '日付が空' => [['performed_on' => ''], 'performed_on', '日付を入力してください。'],
            '日付が不正' => [['performed_on' => '2026-13-45'], 'performed_on', '日付は正しい日付で入力してください。'],
            '日付が未来' => [['performed_on' => '2026-12-11'], 'performed_on', '日付は今日以前にしてください。'],
            'メモが256文字' => [['memo' => str_repeat('あ', 256)], 'memo', 'メモは255文字以内で入力してください。'],
        ];
    }

    /**
     * @param  array<string, string>  $input
     */
    #[DataProvider('invalidInputProvider')]
    public function test_store_rejects_invalid_input(array $input, string $field, string $message): void
    {
        $this->travelTo('2026-12-10 08:00:00');

        $this->post(route('workouts.store'), array_merge(['performed_on' => '2026-12-10', 'memo' => ''], $input))
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseCount('workouts', 0);
    }

    public function test_show_lists_sets_in_id_order(): void
    {
        $workout = Workout::factory()->create(['performed_on' => '2026-12-01', 'memo' => '調子が良かった']);
        $bench = Exercise::factory()->create(['name' => 'ベンチプレス']);
        $pullUp = Exercise::factory()->create(['name' => '懸垂']);
        WorkoutSet::factory()->for($workout)->for($bench)->create(['weight_kg' => '60', 'reps' => 11]);
        WorkoutSet::factory()->for($workout)->for($pullUp)->create(['weight_kg' => '0', 'reps' => 12]);
        WorkoutSet::factory()->for($workout)->for($bench)->create(['weight_kg' => '62.5', 'reps' => 13]);

        $response = $this->get(route('workouts.show', $workout));

        $response->assertOk();
        $response->assertSee('調子が良かった');
        $response->assertSeeInOrder([
            '<td>ベンチプレス</td>', '<td>60.00 kg</td>', '<td>11</td>',
            '<td>懸垂</td>', '<td>自重</td>', '<td>12</td>',
            '<td>ベンチプレス</td>', '<td>62.50 kg</td>', '<td>13</td>',
        ], false);
    }

    public function test_edit_shows_current_values(): void
    {
        $workout = Workout::factory()->create(['performed_on' => '2026-12-01', 'memo' => '軽めに調整']);

        $this->get(route('workouts.edit', $workout))
            ->assertOk()
            ->assertSee('value="2026-12-01"', false)
            ->assertSee('value="軽めに調整"', false);
    }

    public function test_update_changes_workout_and_redirects_to_show(): void
    {
        $workout = Workout::factory()->create(['performed_on' => '2026-12-01', 'memo' => '変更前']);

        $response = $this->put(route('workouts.update', $workout), ['performed_on' => '2026-12-02', 'memo' => '変更後']);

        $response->assertRedirect(route('workouts.show', $workout));
        $response->assertSessionHas('status', 'ワークアウトを更新しました');
        $this->assertDatabaseHas('workouts', ['id' => $workout->id, 'performed_on' => '2026-12-02', 'memo' => '変更後']);
    }

    /**
     * @param  array<string, string>  $input
     */
    #[DataProvider('invalidInputProvider')]
    public function test_update_rejects_invalid_input(array $input, string $field, string $message): void
    {
        $this->travelTo('2026-12-10 08:00:00');
        $workout = Workout::factory()->create(['performed_on' => '2026-12-01', 'memo' => '変更前']);

        $this->put(route('workouts.update', $workout), array_merge(['performed_on' => '2026-12-10', 'memo' => ''], $input))
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseHas('workouts', ['id' => $workout->id, 'performed_on' => '2026-12-01', 'memo' => '変更前']);
    }

    public function test_destroy_deletes_workout_and_its_sets(): void
    {
        $workout = Workout::factory()->create();
        WorkoutSet::factory()->count(2)->for($workout)->create();
        $otherSet = WorkoutSet::factory()->create();

        $response = $this->delete(route('workouts.destroy', $workout));

        $response->assertRedirect(route('workouts.index'));
        $response->assertSessionHas('status', 'ワークアウトを削除しました');
        $this->assertModelMissing($workout);
        $this->assertDatabaseCount('workout_sets', 1);
        $this->assertModelExists($otherSet);
    }

    public function test_seeder_creates_workouts_with_existing_exercises(): void
    {
        $this->seed(ExerciseSeeder::class);
        $this->seed(WorkoutSeeder::class);

        $this->assertDatabaseCount('exercises', 18);
        $this->assertDatabaseCount('workouts', 10);
        Workout::withCount('sets')->get()->each(function (Workout $workout) {
            $this->assertGreaterThanOrEqual(3, $workout->sets_count);
            $this->assertLessThanOrEqual(5, $workout->sets_count);
        });
    }
}
