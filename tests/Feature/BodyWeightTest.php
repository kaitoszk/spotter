<?php

namespace Tests\Feature;

use App\Models\BodyWeight;
use Database\Seeders\BodyWeightSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BodyWeightTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_body_weights_newest_first(): void
    {
        BodyWeight::factory()->create(['measured_on' => '2026-12-01', 'weight_kg' => '70.1']);
        BodyWeight::factory()->create(['measured_on' => '2026-12-03', 'weight_kg' => '70.3']);
        BodyWeight::factory()->create(['measured_on' => '2026-12-02', 'weight_kg' => '70.2']);

        $response = $this->get(route('body-weights.index'));

        $response->assertOk();
        $response->assertSeeInOrder(['2026-12-03', '2026-12-02', '2026-12-01']);
        $response->assertSee('70.3 kg');
    }

    public function test_index_shows_message_when_empty(): void
    {
        $this->get(route('body-weights.index'))
            ->assertOk()
            ->assertSee('まだ記録がありません。');
    }

    public function test_nav_has_link_to_index(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('body-weights.index'));
    }

    public function test_create_shows_form_with_today(): void
    {
        $this->get(route('body-weights.create'))
            ->assertOk()
            ->assertSee('value="'.today()->format('Y-m-d').'"', false);
    }

    public function test_store_creates_body_weight_as_decimal(): void
    {
        $response = $this->post(route('body-weights.store'), [
            'measured_on' => '2026-12-01',
            'weight_kg' => '70.5',
        ]);

        $response->assertRedirect(route('body-weights.index'));
        $response->assertSessionHas('status', '体重を記録しました。');
        $this->assertDatabaseHas('body_weights', ['measured_on' => '2026-12-01', 'weight_kg' => '70.5']);
        $this->assertSame('70.5', BodyWeight::first()->weight_kg);

        $this->followRedirects($response)->assertSee('体重を記録しました。');
    }

    public function test_store_accepts_integer_and_today(): void
    {
        $this->post(route('body-weights.store'), [
            'measured_on' => today()->format('Y-m-d'),
            'weight_kg' => '70',
        ])->assertSessionHasNoErrors();

        $this->assertSame('70.0', BodyWeight::first()->weight_kg);
    }

    public function test_store_rejects_duplicate_date(): void
    {
        BodyWeight::factory()->create(['measured_on' => '2026-12-01']);

        $this->from(route('body-weights.create'))
            ->post(route('body-weights.store'), ['measured_on' => '2026-12-01', 'weight_kg' => '70.0'])
            ->assertRedirect(route('body-weights.create'))
            ->assertSessionHasErrors(['measured_on' => 'この日付はすでに記録されています。']);

        $this->assertDatabaseCount('body_weights', 1);
    }

    /**
     * @param  array<string, string>  $input
     */
    #[DataProvider('invalidInputProvider')]
    public function test_store_rejects_invalid_input(array $input, string $field, string $message): void
    {
        $data = array_merge(['measured_on' => '2026-12-01', 'weight_kg' => '70.0'], $input);

        $this->post(route('body-weights.store'), $data)
            ->assertSessionHasErrors([$field => $message]);

        $this->assertDatabaseCount('body_weights', 0);
    }

    /**
     * @return array<string, array{array<string, string>, string, string}>
     */
    public static function invalidInputProvider(): array
    {
        return [
            '日付が空' => [['measured_on' => ''], 'measured_on', '測定日を入力してください。'],
            '日付が不正' => [['measured_on' => '2026-13-45'], 'measured_on', '測定日は正しい日付で入力してください。'],
            '体重が空' => [['weight_kg' => ''], 'weight_kg', '体重を入力してください。'],
            '体重が数値以外' => [['weight_kg' => 'abc'], 'weight_kg', '体重は数値で入力してください。'],
            '体重が小数2桁' => [['weight_kg' => '70.55'], 'weight_kg', '体重は小数1桁までで入力してください。'],
            '体重が0' => [['weight_kg' => '0'], 'weight_kg', '体重は0より大きい値にしてください。'],
            '体重がマイナス' => [['weight_kg' => '-1.0'], 'weight_kg', '体重は0より大きい値にしてください。'],
            '体重が1000' => [['weight_kg' => '1000.0'], 'weight_kg', '体重は999.9以下にしてください。'],
        ];
    }

    public function test_store_rejects_future_date(): void
    {
        $this->post(route('body-weights.store'), [
            'measured_on' => today()->addDay()->format('Y-m-d'),
            'weight_kg' => '70.0',
        ])->assertSessionHasErrors(['measured_on' => '測定日は今日以前の日付にしてください。']);

        $this->assertDatabaseCount('body_weights', 0);
    }

    public function test_store_accepts_today_at_8am_in_japan(): void
    {
        $this->travelTo(new \DateTimeImmutable('2026-12-10 08:00:00', new \DateTimeZone('Asia/Tokyo')));

        $this->post(route('body-weights.store'), ['measured_on' => '2026-12-10', 'weight_kg' => '70.0'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('body_weights', ['measured_on' => '2026-12-10']);
    }

    public function test_store_rejects_tomorrow_at_8am_in_japan(): void
    {
        $this->travelTo(new \DateTimeImmutable('2026-12-10 08:00:00', new \DateTimeZone('Asia/Tokyo')));

        $this->post(route('body-weights.store'), ['measured_on' => '2026-12-11', 'weight_kg' => '70.0'])
            ->assertSessionHasErrors(['measured_on' => '測定日は今日以前の日付にしてください。']);

        $this->assertDatabaseCount('body_weights', 0);
    }

    public function test_store_accepts_max_weight(): void
    {
        $this->post(route('body-weights.store'), ['measured_on' => '2026-12-01', 'weight_kg' => '999.9'])
            ->assertSessionHasNoErrors();

        $this->assertSame('999.9', BodyWeight::first()->weight_kg);
    }

    public function test_edit_shows_current_values(): void
    {
        $bodyWeight = BodyWeight::factory()->create(['measured_on' => '2026-12-01', 'weight_kg' => '70.5']);

        $this->get(route('body-weights.edit', $bodyWeight))
            ->assertOk()
            ->assertSee('value="2026-12-01"', false)
            ->assertSee('value="70.5"', false);
    }

    public function test_update_changes_body_weight(): void
    {
        $bodyWeight = BodyWeight::factory()->create(['measured_on' => '2026-12-01', 'weight_kg' => '70.5']);

        $response = $this->put(route('body-weights.update', $bodyWeight), [
            'measured_on' => '2026-12-02',
            'weight_kg' => '69.8',
        ]);

        $response->assertRedirect(route('body-weights.index'));
        $response->assertSessionHas('status', '体重を更新しました。');
        $this->assertDatabaseHas('body_weights', ['id' => $bodyWeight->id, 'measured_on' => '2026-12-02', 'weight_kg' => '69.8']);
    }

    public function test_update_allows_keeping_own_date(): void
    {
        $bodyWeight = BodyWeight::factory()->create(['measured_on' => '2026-12-01', 'weight_kg' => '70.5']);

        $this->put(route('body-weights.update', $bodyWeight), ['measured_on' => '2026-12-01', 'weight_kg' => '70.0'])
            ->assertSessionHasNoErrors();

        $this->assertSame('70.0', $bodyWeight->fresh()->weight_kg);
    }

    public function test_update_rejects_date_of_another_record(): void
    {
        BodyWeight::factory()->create(['measured_on' => '2026-12-01']);
        $bodyWeight = BodyWeight::factory()->create(['measured_on' => '2026-12-02', 'weight_kg' => '70.5']);

        $this->put(route('body-weights.update', $bodyWeight), ['measured_on' => '2026-12-01', 'weight_kg' => '70.0'])
            ->assertSessionHasErrors(['measured_on' => 'この日付はすでに記録されています。']);

        $this->assertSame('2026-12-02', $bodyWeight->fresh()->measured_on->format('Y-m-d'));
    }

    public function test_update_rejects_future_date(): void
    {
        $bodyWeight = BodyWeight::factory()->create(['measured_on' => '2026-12-01']);

        $this->put(route('body-weights.update', $bodyWeight), [
            'measured_on' => today()->addDay()->format('Y-m-d'),
            'weight_kg' => '70.0',
        ])->assertSessionHasErrors(['measured_on' => '測定日は今日以前の日付にしてください。']);
    }

    public function test_destroy_deletes_body_weight(): void
    {
        $bodyWeight = BodyWeight::factory()->create();

        $response = $this->delete(route('body-weights.destroy', $bodyWeight));

        $response->assertRedirect(route('body-weights.index'));
        $response->assertSessionHas('status', '体重を削除しました。');
        $this->assertDatabaseMissing('body_weights', ['id' => $bodyWeight->id]);
    }

    public function test_seeder_creates_last_28_days(): void
    {
        $this->seed(BodyWeightSeeder::class);

        $this->assertDatabaseCount('body_weights', 28);
        $this->assertDatabaseHas('body_weights', ['measured_on' => today()->format('Y-m-d')]);
        $this->assertDatabaseHas('body_weights', ['measured_on' => today()->subDays(27)->format('Y-m-d')]);
    }
}
