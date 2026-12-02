<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Блог</title>
    <style>
        body { max-width: 760px; margin: 2rem auto; padding: 0 1rem; font: 1rem/1.5 system-ui, sans-serif; }
        nav, .actions { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
        label { display: block; margin-top: .75rem; }
        input, textarea, button { font: inherit; }
        input[type=text], textarea { box-sizing: border-box; width: 100%; }
        button { cursor: pointer; }
        article { border-bottom: 1px solid #ccc; padding-bottom: .75rem; margin-bottom: .75rem; }
        .body { white-space: pre-wrap; overflow-wrap: anywhere; }
        .notice { padding: .5rem; border: 1px solid #ccc; }
    </style>
</head>
<body>
    <nav><a href="{{ route('blog.index') }}">Блог</a><a href="{{ route('editor.posts.index') }}">Редактор</a></nav>
    <main>
        @if (session('status'))
            <p class="notice" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <ul class="notice" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        @yield('content')
    </main>
</body>
</html>
