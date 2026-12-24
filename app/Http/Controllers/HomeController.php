<?php

namespace App\Http\Controllers;

use App\Models\BodyWeight;
use App\Models\Workout;
use Carbon\CarbonInterface;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestBodyWeight = BodyWeight::orderByDesc('measured_on')->first();

        $recentWorkouts = Workout::withCount('sets')
            ->orderByDesc('performed_on')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        // performed_on は日付だけの文字列で保存されるため、日付文字列どうしで比べる
        $weeklyWorkoutCount = Workout::whereBetween('performed_on', [
            today()->startOfWeek(CarbonInterface::MONDAY)->toDateString(),
            today()->endOfWeek(CarbonInterface::SUNDAY)->toDateString(),
        ])->count();

        return view('home', compact('latestBodyWeight', 'recentWorkouts', 'weeklyWorkoutCount'));
    }
}
