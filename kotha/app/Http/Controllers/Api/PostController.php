<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'category'])
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(10);

        return PostResource::collection($posts);
    }

    public function show(Post $post)
    {
        return new PostResource($post->load(['user', 'category']));
    }

    // অধ্যায় ২১: নিচের তিনটি শুধু টোকেনসহ (routes/api.php-এ auth:sanctum)
    public function store(PostRequest $request)
    {
        $post = $request->user()->posts()->create([
            ...$request->validated(),
            'slug' => Str::slug($request->title) . '-' . time(),
            'published_at' => now(),
        ]);

        return (new PostResource($post))->response()->setStatusCode(201);
    }

    public function update(PostRequest $request, Post $post)
    {
        Gate::authorize('update', $post);
        $post->update($request->validated());

        return new PostResource($post);
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return response()->noContent();
    }
}
