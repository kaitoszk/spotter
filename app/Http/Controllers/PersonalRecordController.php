<?php

namespace App\Http\Controllers;

use App\Models\WorkoutSet;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PersonalRecordController extends Controller
{
    public function index(): View
    {
        // 種目ごとに最大重量のセットを選ぶ。同じ重量なら最初に達成した日（同じ日なら id が小さい方）
        $records = WorkoutSet::with(['workout', 'exercise'])
            ->get()
            ->groupBy('exercise_id')
            ->map(fn (Collection $sets) => $sets->sortBy([
                ['weight_kg', 'desc'],
                [fn (WorkoutSet $a, WorkoutSet $b) => $a->workout->performed_on <=> $b->workout->performed_on],
                ['id', 'asc'],
            ])->first())
            ->sortBy(fn (WorkoutSet $set) => $set->exercise->name)
            ->values();

        return view('personal_records.index', compact('records'));
    }
}
