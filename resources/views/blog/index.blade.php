@extends('layout')
@section('title', 'Статьи')
@section('content')
    <h1>Блог</h1>
    @forelse ($posts as $post)
        <article>
            <h2><a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a></h2>
            <p>{{ $post->published_at->format('d.m.Y H:i') }}</p>
        </article>
    @empty
        <p>Пока нет опубликованных статей.</p>
    @endforelse
@endsection
