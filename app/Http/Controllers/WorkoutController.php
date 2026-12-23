<?php

namespace App\Http\Controllers;

use App\Enums\BodyPart;
use App\Http\Requests\WorkoutRequest;
use App\Models\Exercise;
use App\Models\Workout;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WorkoutController extends Controller
{
    public function index(): View
    {
        $workouts = Workout::withCount('sets')
            ->orderByDesc('performed_on')
            ->orderByDesc('id')
            ->get();

        return view('workouts.index', compact('workouts'));
    }

    public function create(): View
    {
        return view('workouts.create');
    }

    public function store(WorkoutRequest $request): RedirectResponse
    {
        $workout = Workout::create($request->validated());

        return redirect()->route('workouts.show', $workout)->with('status', 'ワークアウトを記録しました');
    }

    public function show(Workout $workout): View
    {
        $workout->load('sets.exercise');

        return view('workouts.show', [
            'workout' => $workout,
            'bodyParts' => BodyPart::cases(),
            'exercisesByBodyPart' => Exercise::orderBy('name')->get()->groupBy(fn (Exercise $exercise) => $exercise->body_part->value),
        ]);
    }

    public function edit(Workout $workout): View
    {
        return view('workouts.edit', compact('workout'));
    }

    public function update(WorkoutRequest $request, Workout $workout): RedirectResponse
    {
        $workout->update($request->validated());

        return redirect()->route('workouts.show', $workout)->with('status', 'ワークアウトを更新しました');
    }

    public function destroy(Workout $workout): RedirectResponse
    {
        $workout->delete();

        return redirect()->route('workouts.index')->with('status', 'ワークアウトを削除しました');
    }
}
