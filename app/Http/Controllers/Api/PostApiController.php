<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListPostsRequest;
use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PostApiController extends Controller
{
    public function index(ListPostsRequest $request): AnonymousResourceCollection
    {
        return PostResource::collection(
            Post::query()->filtered(['status' => 'published', ...$request->validated()])->with(['category', 'tags'])
                ->withCount('comments')->latest('id')->paginate(10)->withQueryString(),
        );
    }

    public function store(PostRequest $request): JsonResponse
    {
        $post = new Post;
        $post->saveWithRelations($request->validated());

        return (new PostResource($post->load(['category', 'tags'])->loadCount('comments')))
            ->response()->setStatusCode(201);
    }

    public function show(Post $post): PostResource
    {
        return new PostResource($post->load(['category', 'tags', 'comments'])->loadCount('comments'));
    }

    public function update(PostRequest $request, Post $post): PostResource
    {
        $post->saveWithRelations($request->validated());

        return new PostResource($post->load(['category', 'tags'])->loadCount('comments'));
    }

    public function destroy(Post $post): JsonResponse
    {
        $post->delete();

        return response()->json(['message' => 'Публикация перемещена в корзину.']);
    }
}
