@extends('layouts.app')

@section('title', '体重')

@section('content')
    <h1>体重</h1>

    <p><a href="{{ route('body-weights.create') }}">体重を記録する</a></p>

    @if ($bodyWeights->isEmpty())
        <p>まだ記録がありません。</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>測定日</th>
                    <th>体重</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bodyWeights as $bodyWeight)
                    <tr>
                        <td>{{ $bodyWeight->measured_on->format('Y-m-d') }}</td>
                        <td>{{ $bodyWeight->weight_kg }} kg</td>
                        <td><a href="{{ route('body-weights.edit', $bodyWeight) }}">編集</a></td>
                        <td>
                            <form method="POST" action="{{ route('body-weights.destroy', $bodyWeight) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit">削除</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
