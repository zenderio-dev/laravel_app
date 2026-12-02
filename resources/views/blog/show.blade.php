@extends('layout')
@section('title', $post->title)
@section('content')
    <h1>{{ $post->title }}</h1>
    <p>{{ $post->published_at->format('d.m.Y H:i') }}</p>
    <div class="body">{{ $post->body }}</div>

    <h2>Комментарии</h2>
    @forelse ($comments as $comment)
        <article>
            <strong>{{ $comment->author }}</strong>
            <div class="body">{{ $comment->body }}</div>
        </article>
    @empty
        <p>Комментариев пока нет.</p>
    @endforelse
    <form method="post" action="{{ route('blog.comment', $post) }}">
        @csrf
        <label for="author">Имя</label>
        <input id="author" name="author" type="text" maxlength="100" value="{{ old('author') }}" required>
        <label for="comment-body">Комментарий</label>
        <textarea id="comment-body" name="body" rows="4" maxlength="5000" required>{{ old('body') }}</textarea>
        <button type="submit">Отправить на модерацию</button>
    </form>
@endsection
