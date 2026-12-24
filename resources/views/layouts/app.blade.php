<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Spotter</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><strong>Spotter</strong></li>
            </ul>
            <ul>
                <li><a href="{{ route('home') }}">ホーム</a></li>
                {{-- 各機能のリンクはここに追記する --}}
                <li><a href="{{ route('body-weights.index') }}">体重</a></li>
                <li><a href="{{ route('exercises.index') }}">種目</a></li>
                <li><a href="{{ route('workouts.index') }}">ワークアウト</a></li>
                <li><a href="{{ route('personal-records.index') }}">自己ベスト</a></li>
            </ul>
        </nav>
    </header>
    <main>
        @if (session('status'))
            <p><mark>{{ session('status') }}</mark></p>
        @endif

        @yield('content')
    </main>
</body>
</html>
