@extends('layouts.app')

@section('title', 'ワークアウト')

@section('content')
    <h1>ワークアウト</h1>

    <p><a href="{{ route('workouts.create') }}">ワークアウトを記録する</a></p>

    @if ($workouts->isEmpty())
        <p>まだ記録がありません</p>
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
                @foreach ($workouts as $workout)
                    <tr>
                        <td><a href="{{ route('workouts.show', $workout) }}">{{ $workout->performed_on->format('Y-m-d') }}</a></td>
                        <td>{{ $workout->memo }}</td>
                        <td>{{ $workout->sets_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
