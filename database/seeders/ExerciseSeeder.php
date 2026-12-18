<?php

namespace Database\Seeders;

use App\Enums\BodyPart;
use App\Models\Exercise;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $exercises = [
            BodyPart::Chest->value => ['ベンチプレス', 'ダンベルフライ', '腕立て伏せ'],
            BodyPart::Back->value => ['デッドリフト', '懸垂', 'ラットプルダウン'],
            BodyPart::Legs->value => ['スクワット', 'レッグプレス', 'ランジ'],
            BodyPart::Shoulders->value => ['ショルダープレス', 'サイドレイズ', 'リアレイズ'],
            BodyPart::Arms->value => ['バーベルカール', 'ダンベルカール', 'トライセプスエクステンション'],
            BodyPart::Abs->value => ['クランチ', 'レッグレイズ', 'プランク'],
        ];

        foreach ($exercises as $bodyPart => $names) {
            foreach ($names as $name) {
                Exercise::firstOrCreate(['name' => $name], ['body_part' => $bodyPart]);
            }
        }
    }
}
