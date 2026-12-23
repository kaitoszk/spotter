<?php

namespace Tests\Feature;

use App\Enums\BodyPart;
use App\Models\Exercise;
use App\Models\WorkoutSet;
use Database\Seeders\ExerciseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ExerciseTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_shows_exercises_with_japanese_body_part_ordered_by_body_part(): void
    {
        Exercise::factory()->create(['name' => 'クランチ', 'body_part' => BodyPart::Abs]);
        Exercise::factory()->create(['name' => 'ベンチプレス', 'body_part' => BodyPart::Chest]);
        Exercise::factory()->create(['name' => 'スクワット', 'body_part' => BodyPart::Legs]);

        $response = $this->get(route('exercises.index'));

        $response->assertOk();
        $response->assertSeeInOrder(['胸', 'ベンチプレス', '脚', 'スクワット', '腹', 'クランチ']);
    }

    public function test_index_shows_message_when_empty(): void
    {
        $this->get(route('exercises.index'))
            ->assertOk()
            ->assertSee('種目がまだ登録されていません');
    }

    public function test_create_shows_form(): void
    {
        $this->get(route('exercises.create'))
            ->assertOk()
            ->assertSee('種目の登録')
            ->assertSee('背中');
    }

    public function test_store_creates_exercise(): void
    {
        $response = $this->post(route('exercises.store'), [
            'name' => 'ベンチプレス',
            'body_part' => 'chest',
        ]);

        $response->assertRedirect(route('exercises.index'));
        $response->assertSessionHas('status', '種目を登録しました');
        $this->assertDatabaseHas('exercises', ['name' => 'ベンチプレス', 'body_part' => 'chest']);

        $this->followRedirects($response)->assertSee('種目を登録しました');
    }

    public function test_store_rejects_duplicate_name(): void
    {
        Exercise::factory()->create(['name' => 'ベンチプレス']);

        $this->from(route('exercises.create'))
            ->post(route('exercises.store'), ['name' => 'ベンチプレス', 'body_part' => 'chest'])
            ->assertRedirect(route('exercises.create'))
            ->assertSessionHasErrors(['name' => 'その種目名はすでに登録されています。']);

        $this->assertDatabaseCount('exercises', 1);
    }

    public function test_store_shows_validation_error_on_form(): void
    {
        Exercise::factory()->create(['name' => 'ベンチプレス']);

        $this->from(route('exercises.create'))
            ->followingRedirects()
            ->post(route('exercises.store'), ['name' => 'ベンチプレス', 'body_part' => 'chest'])
            ->assertSee('その種目名はすでに登録されています。');
    }

    /**
     * @return array<string, array{array<string, string>, string}>
     */
    public static function invalidInputProvider(): array
    {
        return [
            '名前が空' => [['name' => '', 'body_part' => 'chest'], 'name'],
            '名前が51文字' => [['name' => str_repeat('あ', 51), 'body_part' => 'chest'], 'name'],
            '部位が空' => [['name' => 'ベンチプレス', 'body_part' => ''], 'body_part'],
            '部位が Enum 以外' => [['name' => 'ベンチプレス', 'body_part' => 'neck'], 'body_part'],
        ];
    }

    /**
     * @param  array<string, string>  $input
     */
    #[DataProvider('invalidInputProvider')]
    public function test_store_rejects_invalid_input(array $input, string $errorField): void
    {
        $this->post(route('exercises.store'), $input)
            ->assertSessionHasErrors($errorField);

        $this->assertDatabaseCount('exercises', 0);
    }

    public function test_store_accepts_50_characters_name(): void
    {
        $this->post(route('exercises.store'), ['name' => str_repeat('あ', 50), 'body_part' => 'chest'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('exercises', 1);
    }

    public function test_edit_shows_form_with_current_values(): void
    {
        $exercise = Exercise::factory()->create(['name' => 'ベンチプレス', 'body_part' => BodyPart::Chest]);

        $this->get(route('exercises.edit', $exercise))
            ->assertOk()
            ->assertSee('種目の編集')
            ->assertSee('value="ベンチプレス"', false)
            ->assertSee('<option value="chest" selected>', false);
    }

    public function test_update_updates_exercise(): void
    {
        $exercise = Exercise::factory()->create(['name' => 'ベンチプレス', 'body_part' => BodyPart::Chest]);

        $response = $this->put(route('exercises.update', $exercise), [
            'name' => 'インクラインベンチプレス',
            'body_part' => 'chest',
        ]);

        $response->assertRedirect(route('exercises.index'));
        $response->assertSessionHas('status', '種目を更新しました');
        $this->assertDatabaseHas('exercises', ['id' => $exercise->id, 'name' => 'インクラインベンチプレス']);
    }

    public function test_update_allows_keeping_same_name(): void
    {
        $exercise = Exercise::factory()->create(['name' => 'ベンチプレス', 'body_part' => BodyPart::Chest]);

        $this->put(route('exercises.update', $exercise), ['name' => 'ベンチプレス', 'body_part' => 'arms'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('exercises.index'));

        $this->assertDatabaseHas('exercises', ['id' => $exercise->id, 'body_part' => 'arms']);
    }

    public function test_update_rejects_name_of_another_exercise(): void
    {
        Exercise::factory()->create(['name' => 'スクワット']);
        $exercise = Exercise::factory()->create(['name' => 'ベンチプレス']);

        $this->put(route('exercises.update', $exercise), ['name' => 'スクワット', 'body_part' => 'chest'])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseHas('exercises', ['id' => $exercise->id, 'name' => 'ベンチプレス']);
    }

    /**
     * @param  array<string, string>  $input
     */
    #[DataProvider('invalidInputProvider')]
    public function test_update_rejects_invalid_input(array $input, string $errorField): void
    {
        $exercise = Exercise::factory()->create(['name' => '元の名前']);

        $this->put(route('exercises.update', $exercise), $input)
            ->assertSessionHasErrors($errorField);

        $this->assertDatabaseHas('exercises', ['id' => $exercise->id, 'name' => '元の名前']);
    }

    public function test_destroy_deletes_exercise(): void
    {
        $exercise = Exercise::factory()->create();

        $response = $this->delete(route('exercises.destroy', $exercise));

        $response->assertRedirect(route('exercises.index'));
        $response->assertSessionHas('status', '種目を削除しました');
        $this->assertModelMissing($exercise);
    }

    public function test_destroy_rejects_exercise_in_use(): void
    {
        $exercise = WorkoutSet::factory()->create()->exercise;

        $response = $this->delete(route('exercises.destroy', $exercise));

        $response->assertRedirect(route('exercises.index'));
        $response->assertSessionHas('status', '使用中のため削除できません');
        $this->assertModelExists($exercise);

        $this->followRedirects($response)->assertSee('使用中のため削除できません');
    }

    public function test_nav_has_link_to_exercises(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('exercises.index').'"', false);
    }

    public function test_seeder_can_run_twice(): void
    {
        $this->seed(ExerciseSeeder::class);
        $this->seed(ExerciseSeeder::class);

        $this->assertDatabaseCount('exercises', 18);
    }
}
