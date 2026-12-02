@extends('layout')
@section('title', 'Редактор')
@section('content')
    <h1>Статьи</h1>
    <p><a href="{{ route('editor.posts.create') }}">Создать статью</a></p>
    @forelse ($posts as $post)
        <article>
            <h2><a href="{{ route('editor.posts.edit', $post) }}">{{ $post->title }}</a></h2>
            @if ($post->published_at)
                <p>Опубликована {{ $post->published_at->format('d.m.Y H:i') }}</p>
            @elseif ($post->scheduled_at)
                <p>Запланирована на {{ $post->scheduled_at->format('d.m.Y H:i') }}</p>
            @else
                <p>Черновик</p>
            @endif
        </article>
    @empty
        <p>Статей пока нет.</p>
    @endforelse
@endsection
