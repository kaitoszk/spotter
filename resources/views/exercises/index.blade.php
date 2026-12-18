@extends('layouts.app')

@section('title', '種目')

@section('content')
    <h1>種目</h1>

    <p><a href="{{ route('exercises.create') }}">種目を登録する</a></p>

    @if ($exercises->isEmpty())
        <p>種目がまだ登録されていません</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>部位</th>
                    <th>種目名</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($exercises as $exercise)
                    <tr>
                        <td>{{ $exercise->body_part->label() }}</td>
                        <td>{{ $exercise->name }}</td>
                        <td>
                            <a href="{{ route('exercises.edit', $exercise) }}">編集</a>
                            <form method="POST" action="{{ route('exercises.destroy', $exercise) }}">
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
