@extends('layout')
@section('title', $post->exists ? 'Редактировать статью' : 'Новая статья')
@section('content')
    <h1>@yield('title')</h1>
    <form method="post" action="{{ $post->exists ? route('editor.posts.update', $post) : route('editor.posts.store') }}">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif
        <label for="title">Заголовок</label>
        <input id="title" name="title" type="text" maxlength="200" value="{{ old('title', $post->title) }}" required>
        <label for="body">Текст</label>
        <textarea id="body" name="body" rows="10" maxlength="15000" required>{{ old('body', $post->body) }}</textarea>
        @unless ($post->published_at)
            <label for="scheduled_at">Время публикации (Иркутск, необязательно)</label>
            <input id="scheduled_at" name="scheduled_at" type="datetime-local" value="{{ old('scheduled_at', $post->scheduled_at?->format('Y-m-d\TH:i')) }}">
        @endunless
        <p><button type="submit">Сохранить</button></p>
    </form>

    @if ($post->exists)
        <div class="actions">
            @if ($post->published_at)
                <form method="post" action="{{ route('editor.posts.unpublish', $post) }}">
                    @csrf
                    <button type="submit">Снять с публикации</button>
                </form>
                <a href="{{ route('blog.show', $post) }}">Открыть в блоге</a>
            @else
                <form method="post" action="{{ route('editor.posts.publish', $post) }}">
                    @csrf
                    <button type="submit">Опубликовать сейчас</button>
                </form>
            @endif
            <form method="post" action="{{ route('editor.posts.destroy', $post) }}">
                @csrf
                @method('DELETE')
                <button type="submit">Удалить статью</button>
            </form>
        </div>

        <h2>Модерация комментариев</h2>
        @forelse ($comments as $comment)
            <article>
                <strong>{{ $comment->author }}</strong>
                <div class="body">{{ $comment->body }}</div>
                <p>{{ ['pending' => 'На модерации', 'approved' => 'Одобрен', 'rejected' => 'Отклонён'][$comment->status] }}</p>
                <form method="post" action="{{ route('editor.comments.moderate', [$post, $comment]) }}">
                    @csrf
                    @method('PATCH')
                    <button name="status" value="approved" @disabled($comment->status === 'approved')>Одобрить</button>
                    <button name="status" value="rejected" @disabled($comment->status === 'rejected')>Отклонить</button>
                </form>
            </article>
        @empty
            <p>Комментариев пока нет.</p>
        @endforelse
    @endif
@endsection
