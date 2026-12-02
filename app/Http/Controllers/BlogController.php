<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('blog.index', ['posts' => Post::published()->latest('published_at')->get()]);
    }

    public function show(Post $post): View
    {
        abort_if($post->published_at === null, 404);

        $comments = $post->comments()->where('status', 'approved')->oldest('id')->get();

        return view('blog.show', compact('post', 'comments'));
    }

    public function comment(Request $request, Post $post): RedirectResponse
    {
        abort_if($post->published_at === null, 404);

        $post->comments()->create($request->validate([
            'author' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'max:5000'],
        ]));

        return to_route('blog.show', $post)->with('status', 'Комментарий отправлен на модерацию.');
    }
}
