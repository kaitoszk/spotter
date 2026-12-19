@extends('layouts.app')

@section('title', '体重を記録')

@section('content')
    <h1>体重を記録</h1>

    <form method="POST" action="{{ route('body-weights.store') }}">
        @csrf

        <label>
            測定日
            <input type="date" name="measured_on" value="{{ old('measured_on', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required @error('measured_on') aria-invalid="true" @enderror>
            @error('measured_on')
                <small>{{ $message }}</small>
            @enderror
        </label>

        <label>
            体重（kg）
            <input type="number" name="weight_kg" value="{{ old('weight_kg') }}" step="0.1" min="0.1" max="999.9" required @error('weight_kg') aria-invalid="true" @enderror>
            @error('weight_kg')
                <small>{{ $message }}</small>
            @enderror
        </label>

        <button type="submit">記録する</button>
    </form>

    <p><a href="{{ route('body-weights.index') }}">一覧に戻る</a></p>
@endsection
