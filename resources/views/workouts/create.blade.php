@extends('layouts.app')

@section('title', 'ワークアウトを記録')

@section('content')
    <h1>ワークアウトを記録</h1>

    <form method="POST" action="{{ route('workouts.store') }}">
        @csrf
        @include('workouts._form', ['workout' => null])
        <button type="submit">記録する</button>
    </form>

    <p><a href="{{ route('workouts.index') }}">一覧に戻る</a></p>
@endsection
