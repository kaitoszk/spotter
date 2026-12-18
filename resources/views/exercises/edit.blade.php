@extends('layouts.app')

@section('title', '種目の編集')

@section('content')
    <h1>種目の編集</h1>

    <form method="POST" action="{{ route('exercises.update', $exercise) }}">
        @csrf
        @method('PUT')
        @include('exercises._form')
        <button type="submit">更新する</button>
    </form>

    <p><a href="{{ route('exercises.index') }}">一覧に戻る</a></p>
@endsection
