<?php

namespace App\Http\Controllers;

use App\Enums\BodyPart;
use App\Http\Requests\StoreExerciseRequest;
use App\Http\Requests\UpdateExerciseRequest;
use App\Models\Exercise;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExerciseController extends Controller
{
    public function index(): View
    {
        $order = array_flip(array_column(BodyPart::cases(), 'value'));

        $exercises = Exercise::orderBy('name')
            ->get()
            ->sortBy(fn (Exercise $exercise) => $order[$exercise->body_part->value])
            ->values();

        return view('exercises.index', compact('exercises'));
    }

    public function create(): View
    {
        return view('exercises.create', ['bodyParts' => BodyPart::cases()]);
    }

    public function store(StoreExerciseRequest $request): RedirectResponse
    {
        Exercise::create($request->validated());

        return redirect()->route('exercises.index')->with('status', '種目を登録しました');
    }

    public function edit(Exercise $exercise): View
    {
        return view('exercises.edit', [
            'exercise' => $exercise,
            'bodyParts' => BodyPart::cases(),
        ]);
    }

    public function update(UpdateExerciseRequest $request, Exercise $exercise): RedirectResponse
    {
        $exercise->update($request->validated());

        return redirect()->route('exercises.index')->with('status', '種目を更新しました');
    }

    public function destroy(Exercise $exercise): RedirectResponse
    {
        if ($exercise->workoutSets()->exists()) {
            return redirect()->route('exercises.index')->with('status', '使用中のため削除できません');
        }

        $exercise->delete();

        return redirect()->route('exercises.index')->with('status', '種目を削除しました');
    }
}
