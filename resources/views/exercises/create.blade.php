@extends('layouts.app')

@section('title', '種目の登録')

@section('content')
    <h1>種目の登録</h1>

    <form method="POST" action="{{ route('exercises.store') }}">
        @csrf
        @include('exercises._form', ['exercise' => null])
        <button type="submit">登録する</button>
    </form>

    <p><a href="{{ route('exercises.index') }}">一覧に戻る</a></p>
@endsection
