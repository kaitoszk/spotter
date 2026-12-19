<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBodyWeightRequest;
use App\Http\Requests\UpdateBodyWeightRequest;
use App\Models\BodyWeight;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BodyWeightController extends Controller
{
    public function index(): View
    {
        $bodyWeights = BodyWeight::orderByDesc('measured_on')->get();

        return view('body_weights.index', compact('bodyWeights'));
    }

    public function create(): View
    {
        return view('body_weights.create');
    }

    public function store(StoreBodyWeightRequest $request): RedirectResponse
    {
        BodyWeight::create($request->validated());

        return redirect()->route('body-weights.index')->with('status', '体重を記録しました。');
    }

    public function edit(BodyWeight $bodyWeight): View
    {
        return view('body_weights.edit', compact('bodyWeight'));
    }

    public function update(UpdateBodyWeightRequest $request, BodyWeight $bodyWeight): RedirectResponse
    {
        $bodyWeight->update($request->validated());

        return redirect()->route('body-weights.index')->with('status', '体重を更新しました。');
    }

    public function destroy(BodyWeight $bodyWeight): RedirectResponse
    {
        $bodyWeight->delete();

        return redirect()->route('body-weights.index')->with('status', '体重を削除しました。');
    }
}
