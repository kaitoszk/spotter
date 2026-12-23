<?php

namespace App\Http\Controllers;

use App\Enums\BodyPart;
use App\Http\Requests\WorkoutSetRequest;
use App\Models\Exercise;
use App\Models\Workout;
use App\Models\WorkoutSet;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WorkoutSetController extends Controller
{
    public function store(WorkoutSetRequest $request, Workout $workout): RedirectResponse
    {
        $workout->sets()->create($request->validated());

        return redirect()->route('workouts.show', $workout)->with('status', 'セットを追加しました');
    }

    public function edit(WorkoutSet $set): View
    {
        return view('workout_sets.edit', [
            'set' => $set,
            'bodyParts' => BodyPart::cases(),
            'exercisesByBodyPart' => Exercise::orderBy('name')->get()->groupBy(fn (Exercise $exercise) => $exercise->body_part->value),
        ]);
    }

    public function update(WorkoutSetRequest $request, WorkoutSet $set): RedirectResponse
    {
        $set->update($request->validated());

        return redirect()->route('workouts.show', $set->workout_id)->with('status', 'セットを更新しました');
    }

    public function destroy(WorkoutSet $set): RedirectResponse
    {
        $set->delete();

        return redirect()->route('workouts.show', $set->workout_id)->with('status', 'セットを削除しました');
    }
}
