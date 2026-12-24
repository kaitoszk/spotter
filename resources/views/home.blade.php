@extends('layouts.app')

@section('title', 'ホーム')

@section('content')
    <h1>ホーム</h1>
    <p>Spotter は、筋トレの種目・ワークアウト・体重を記録する個人用アプリです。</p>

    <section>
        <h2>最新の体重</h2>
        @if ($latestBodyWeight === null)
            <p>まだ記録がありません</p>
            <p><a href="{{ route('body-weights.create') }}">体重を記録する</a></p>
        @else
            <p>{{ $latestBodyWeight->measured_on->format('Y-m-d') }} {{ $latestBodyWeight->weight_kg }} kg</p>
        @endif
    </section>

    <section>
        <h2>直近のワークアウト</h2>
        @if ($recentWorkouts->isEmpty())
            <p>まだ記録がありません</p>
            <p><a href="{{ route('workouts.create') }}">ワークアウトを記録する</a></p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>日付</th>
                        <th>メモ</th>
                        <th>セット数</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentWorkouts as $workout)
                        <tr>
                            <td><a href="{{ route('workouts.show', $workout) }}">{{ $workout->performed_on->format('Y-m-d') }}</a></td>
                            <td>{{ $workout->memo }}</td>
                            <td>{{ $workout->sets_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

    <section>
        <h2>今週のトレーニング</h2>
        <p>今週のトレーニング: {{ $weeklyWorkoutCount }} 回</p>
    </section>
@endsection
