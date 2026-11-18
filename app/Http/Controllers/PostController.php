<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListPostsRequest;
use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(ListPostsRequest $request): View
    {
        return view('posts.index', [
            'posts' => Post::query()->filtered($request->validated())
                ->with(['category', 'tags'])->withCount('comments')
                ->latest('id')->paginate(10)->withQueryString(),
            'categories' => Category::withCount('posts')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('posts.create', [
            'post' => new Post,
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $post = new Post;
        $post->saveWithRelations($request->validated());

        return to_route('posts.show', $post)->with('success', 'Публикация создана.');
    }

    public function show(Post $post): View
    {
        return view('posts.show', ['post' => $post->load(['category', 'tags', 'comments'])]);
    }

    public function edit(Post $post): View
    {
        return view('posts.edit', [
            'post' => $post->load('tags'),
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $post->saveWithRelations($request->validated());

        return to_route('posts.show', $post)->with('success', 'Публикация обновлена.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return to_route('posts.index')->with('success', 'Публикация перемещена в корзину.');
    }

    public function restore(int $post): RedirectResponse
    {
        Post::onlyTrashed()->findOrFail($post)->restore();

        return to_route('posts.index')->with('success', 'Публикация восстановлена.');
    }
}