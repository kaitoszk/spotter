@extends('layouts.app')

@section('title', 'ワークアウトの詳細')

@section('content')
    <h1>{{ $workout->performed_on->format('Y-m-d') }} のワークアウト</h1>

    @if ($workout->memo !== null)
        <p>{{ $workout->memo }}</p>
    @endif

    <p><a href="{{ route('workouts.edit', $workout) }}">ワークアウトを編集する</a></p>

    <h2>セット</h2>

    @if ($workout->sets->isEmpty())
        <p>セットがまだありません</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>種目</th>
                    <th>重量</th>
                    <th>回数</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($workout->sets as $set)
                    <tr>
                        <td>{{ $set->exercise->name }}</td>
                        <td>{{ $set->weight_kg === '0.00' ? '自重' : $set->weight_kg.' kg' }}</td>
                        <td>{{ $set->reps }}</td>
                        <td>
                            <a href="{{ route('sets.edit', $set) }}">編集</a>
                            <form method="POST" action="{{ route('sets.destroy', $set) }}">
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

    <h2>セットを追加</h2>

    @if ($exercisesByBodyPart->isEmpty())
        <p>先に種目を登録してください</p>
        <p><a href="{{ route('exercises.create') }}">種目を登録する</a></p>
    @else
        <form method="POST" action="{{ route('workouts.sets.store', $workout) }}">
            @csrf
            {{-- 直前のセットの値を初期値にする --}}
            @include('workout_sets._form', ['set' => $workout->sets->last()])
            <button type="submit">追加する</button>
        </form>
    @endif

    <p><a href="{{ route('workouts.index') }}">一覧に戻る</a></p>

    <form method="POST" action="{{ route('workouts.destroy', $workout) }}">
        @csrf
        @method('DELETE')
        <button type="submit">ワークアウトを削除する</button>
    </form>
@endsection
