@extends('layouts.app')

@section('title', 'セットを編集')

@section('content')
    <h1>セットを編集</h1>

    <form method="POST" action="{{ route('sets.update', $set) }}">
        @csrf
        @method('PUT')
        @include('workout_sets._form')
        <button type="submit">更新する</button>
    </form>

    <p><a href="{{ route('workouts.show', $set->workout_id) }}">ワークアウトに戻る</a></p>
@endsection
