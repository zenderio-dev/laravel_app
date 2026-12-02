<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EditorController extends Controller
{
    public function index(): View
    {
        return view('editor.index', ['posts' => Post::latest('id')->get()]);
    }

    public function create(): View
    {
        return view('editor.form', ['post' => new Post]);
    }

    public function store(Request $request): RedirectResponse
    {
        $post = Post::create($this->validatePost($request));

        return to_route('editor.posts.edit', $post)->with('status', 'Статья сохранена.');
    }

    public function edit(Post $post): View
    {
        return view('editor.form', ['post' => $post, 'comments' => $post->comments()->latest('id')->get()]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validatePost($request);

        DB::transaction(function () use ($post, $data) {
            $current = Post::lockForUpdate()->findOrFail($post->id);
            if ($current->published_at !== null) {
                unset($data['scheduled_at']);
            }
            $current->update($data);
        });

        return to_route('editor.posts.edit', $post)->with('status', 'Изменения сохранены.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return to_route('editor.posts.index')->with('status', 'Статья удалена.');
    }

    public function publish(Post $post): RedirectResponse
    {
        $post->publish();

        return to_route('editor.posts.edit', $post)->with('status', 'Статья опубликована.');
    }

    public function unpublish(Post $post): RedirectResponse
    {
        $post->forceFill(['published_at' => null, 'scheduled_at' => null])->save();

        return to_route('editor.posts.edit', $post)->with('status', 'Статья снята с публикации.');
    }

    public function moderate(Request $request, Post $post, Comment $comment): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:approved,rejected']]);
        $comment->forceFill($data)->save();

        return to_route('editor.posts.edit', $post)->with('status', 'Решение сохранено.');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:15000'],
            'scheduled_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
        ]);
    }
}
