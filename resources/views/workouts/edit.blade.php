@extends('layouts.app')

@section('title', 'ワークアウトを編集')

@section('content')
    <h1>ワークアウトを編集</h1>

    <form method="POST" action="{{ route('workouts.update', $workout) }}">
        @csrf
        @method('PUT')
        @include('workouts._form')
        <button type="submit">更新する</button>
    </form>

    <p><a href="{{ route('workouts.show', $workout) }}">詳細に戻る</a></p>
@endsection
