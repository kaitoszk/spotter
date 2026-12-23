<?php

namespace Tests\Feature;

use App\Enums\BodyPart;
use App\Models\Exercise;
use App\Models\Workout;
use App\Models\WorkoutSet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WorkoutSetTest extends TestCase
{
    use RefreshDatabase;

    public function test_form_is_empty_for_first_set(): void
    {
        Exercise::factory()->create();
        $workout = Workout::factory()->create();

        $this->get(route('workouts.show', $workout))
            ->assertOk()
            ->assertSee('name="weight_kg" value=""', false)
            ->assertSee('name="reps" value=""', false)
            ->assertDontSee(' selected>', false);
    }

    public function test_form_has_values_of_last_set(): void
    {
        $workout = Workout::factory()->create();
        WorkoutSet::factory()->for($workout)->create(['weight_kg' => '60', 'reps' => 10]);
        $last = WorkoutSet::factory()->for($workout)->create(['weight_kg' => '62.5', 'reps' => 8]);
        // 別のワークアウトのセットは使わない
        WorkoutSet::factory()->create(['weight_kg' => '99', 'reps' => 1]);

        $this->get(route('workouts.show', $workout))
            ->assertOk()
            ->assertSee('<option value="'.$last->exercise_id.'" selected>', false)
            ->assertSee('name="weight_kg" value="62.50"', false)
            ->assertSee('name="reps" value="8"', false);
    }

    public function test_form_groups_exercises_by_body_part(): void
    {
        Exercise::factory()->create(['name' => 'Crunch', 'body_part' => BodyPart::Abs]);
        Exercise::factory()->create(['name' => 'Fly', 'body_part' => BodyPart::Chest]);
        Exercise::factory()->create(['name' => 'Bench', 'body_part' => BodyPart::Chest]);

        $this->get(route('workouts.show', Workout::factory()->create()))
            ->assertSeeInOrder(['<optgroup label="胸">', 'Bench', 'Fly', '<optgroup label="腹">', 'Crunch'], false)
            ->assertDontSee('<optgroup label="背中">', false);
    }

    public function test_show_links_to_exercise_create_when_no_exercises(): void
    {
        $this->get(route('workouts.show', Workout::factory()->create()))
            ->assertOk()
            ->assertSee('先に種目を登録してください')
            ->assertSee('href="'.route('exercises.create').'"', false)
            ->assertDontSee('name="exercise_id"', false);
    }

    public function test_store_adds_set_as_decimal(): void
    {
        $workout = Workout::factory()->create();
        $exercise = Exercise::factory()->create();

        $response = $this->post(route('workouts.sets.store', $workout), [
            'exercise_id' => $exercise->id,
            'weight_kg' => '62.25',
            'reps' => '10',
        ]);

        $response->assertRedirect(route('workouts.show', $workout));
        $response->assertSessionHas('status', 'セットを追加しました');
        $this->assertDatabaseHas('workout_sets', ['workout_id' => $workout->id, 'exercise_id' => $exercise->id, 'reps' => 10]);
        $this->assertSame('62.25', WorkoutSet::sole()->weight_kg);

        $this->followRedirects($response)->assertSee('セットを追加しました');
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function boundaryProvider(): array
    {
        return [
            '最小' => ['0', '1'],
            '最大' => ['999.99', '999'],
        ];
    }

    #[DataProvider('boundaryProvider')]
    public function test_store_accepts_boundary_values(string $weightKg, string $reps): void
    {
        $this->post(route('workouts.sets.store', Workout::factory()->create()), [
            'exercise_id' => Exercise::factory()->create()->id,
            'weight_kg' => $weightKg,
            'reps' => $reps,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('workout_sets', 1);
    }

    /**
     * @return array<string, array{array<string, string>, string, string}>
     */
    public static function invalidInputProvider(): array
    {
        return [
            '種目が空' => [['exercise_id' => ''], 'exercise_id', '種目を選択してください。'],
            '種目が存在しない' => [['exercise_id' => '9999'], 'exercise_id', '種目の値が正しくありません。'],
            '重量が空' => [['weight_kg' => ''], 'weight_kg', '重量を入力してください。'],
            '重量が数値以外' => [['weight_kg' => 'abc'], 'weight_kg', '重量は数値で入力してください。'],
            '重量が小数3桁' => [['weight_kg' => '60.125'], 'weight_kg', '重量は小数2桁までで入力してください。'],
            '重量がマイナス' => [['weight_kg' => '-1'], 'weight_kg', '重量は0以上にしてください。'],
            '重量が1000' => [['weight_kg' => '1000'], 'weight_kg', '重量は999.99以下にしてください。'],
            '回数が空' => [['reps' => ''], 'reps', '回数を入力してください。'],
            '回数が小数' => [['reps' => '1.5'], 'reps', '回数は整数で入力してください。'],
            '回数が0' => [['reps' => '0'], 'reps', '回数は1以上にしてください。'],
            '回数が1000' => [['reps' => '1000'], 'reps', '回数は999以下にしてください。'],
        ];
    }

    /**
     * @param  array<string, string>  $input
     */
    #[DataProvider('invalidInputProvider')]
    public function test_store_rejects_invalid_input(array $input, string $field, string $message): void
    {
        $valid = ['exercise_id' => Exercise::factory()->create()->id, 'weight_kg' => '60', 'reps' => '10'];

        $this->post(route('workouts.sets.store', Workout::factory()->create()), array_merge($valid, $input))
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseCount('workout_sets', 0);
    }

    public function test_store_error_keeps_input_instead_of_last_set(): void
    {
        $set = WorkoutSet::factory()->create(['weight_kg' => '60', 'reps' => 10]);

        $this->from(route('workouts.show', $set->workout_id))
            ->followingRedirects()
            ->post(route('workouts.sets.store', $set->workout_id), [
                'exercise_id' => $set->exercise_id,
                'weight_kg' => '70.5',
                'reps' => '0',
            ])
            ->assertSee('回数は1以上にしてください。')
            ->assertSee('name="weight_kg" value="70.5"', false)
            ->assertSee('name="reps" value="0"', false);
    }

    public function test_edit_shows_current_values(): void
    {
        $set = WorkoutSet::factory()->create(['weight_kg' => '60', 'reps' => 10]);

        $this->get(route('sets.edit', $set))
            ->assertOk()
            ->assertSee('<option value="'.$set->exercise_id.'" selected>', false)
            ->assertSee('value="60.00"', false)
            ->assertSee('value="10"', false);
    }

    public function test_update_changes_set(): void
    {
        $set = WorkoutSet::factory()->create(['weight_kg' => '60', 'reps' => 10]);
        $exercise = Exercise::factory()->create();

        $response = $this->put(route('sets.update', $set), [
            'exercise_id' => $exercise->id,
            'weight_kg' => '65.5',
            'reps' => '8',
        ]);

        $response->assertRedirect(route('workouts.show', $set->workout_id));
        $response->assertSessionHas('status', 'セットを更新しました');
        $set->refresh();
        $this->assertSame($exercise->id, $set->exercise_id);
        $this->assertSame('65.50', $set->weight_kg);
        $this->assertSame(8, $set->reps);
    }

    /**
     * @param  array<string, string>  $input
     */
    #[DataProvider('invalidInputProvider')]
    public function test_update_rejects_invalid_input(array $input, string $field, string $message): void
    {
        $set = WorkoutSet::factory()->create(['weight_kg' => '60', 'reps' => 10]);
        $valid = ['exercise_id' => $set->exercise_id, 'weight_kg' => '70', 'reps' => '5'];

        $this->put(route('sets.update', $set), array_merge($valid, $input))
            ->assertSessionHasErrors([$field => $message]);

        $set->refresh();
        $this->assertSame('60.00', $set->weight_kg);
        $this->assertSame(10, $set->reps);
    }

    public function test_destroy_deletes_only_the_set(): void
    {
        $set = WorkoutSet::factory()->create();

        $response = $this->delete(route('sets.destroy', $set));

        $response->assertRedirect(route('workouts.show', $set->workout_id));
        $response->assertSessionHas('status', 'セットを削除しました');
        $this->assertModelMissing($set);
        $this->assertDatabaseHas('workouts', ['id' => $set->workout_id]);
    }
}
