<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Middleware('auth', except: ['index', 'show'])]
class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'category'])->withCount('comments')
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(5);

        return view('posts.index', ['posts' => $posts]);
    }

    public function show(Request $request, Post $post)
    {
        $viewed = $request->session()->get('viewed_posts', []);
        if (! in_array($post->id, $viewed)) {
            $post->increment('views');
            $request->session()->push('viewed_posts', $post->id);
        }

        $post->load(['user', 'category', 'comments.user']);

        return view('posts.show', ['post' => $post]);
    }

    public function create()
    {
        return view('posts.create', [
            'post' => new Post,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(PostRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']) . '-' . time();
        $data['published_at'] = now();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $post = $request->user()->posts()->create($data);

        return to_route('posts.show', $post)->with('success', 'পোস্টটি প্রকাশিত হয়েছে!');
    }

    public function edit(Post $post)
    {
        Gate::authorize('update', $post);

        return view('posts.edit', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(PostRequest $request, Post $post)
    {
        Gate::authorize('update', $post);
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            if ($post->cover) {
                Storage::disk('public')->delete($post->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $post->update($data);

        return to_route('posts.show', $post)->with('success', 'পরিবর্তন সংরক্ষিত হয়েছে।');
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);

        if ($post->cover) {
            Storage::disk('public')->delete($post->cover);
        }
        $post->delete();

        return to_route('posts.index')->with('success', 'পোস্টটি মুছে ফেলা হয়েছে।');
    }
}
