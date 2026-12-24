@extends('layouts.app')

@section('title', '自己ベスト')

@section('content')
    <h1>自己ベスト</h1>

    @if ($records->isEmpty())
        <p>まだ記録がありません</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>種目</th>
                    <th>最大重量</th>
                    <th>回数</th>
                    <th>達成日</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($records as $set)
                    <tr>
                        <td>{{ $set->exercise->name }}</td>
                        <td>{{ $set->weight_kg === '0.00' ? '自重' : $set->weight_kg.' kg' }}</td>
                        <td>{{ $set->reps }}</td>
                        <td><a href="{{ route('workouts.show', $set->workout) }}">{{ $set->workout->performed_on->format('Y-m-d') }}</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
