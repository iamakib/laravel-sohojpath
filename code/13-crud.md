# অধ্যায় ১৩: CRUD অপারেশন

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ১৩-এর সব কোড, বইয়ের ক্রমে।

### ১. routes/web.php

```php
<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::resource('posts', PostController::class);

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
```

### ২. app/Http/Controllers/PostController.php

```php
<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    // index() ও show() — অধ্যায় ১২-এর মতো

    public function create()
    {
        return view('posts.create', [
            'post' => new Post,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:200',
            'body' => 'required',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $data['slug'] = Str::slug($data['title']) . '-' . time();
        $data['published_at'] = now();

        $post = User::first()->posts()->create($data);   // অধ্যায় ১৬-এ বদলাবে

        return to_route('posts.show', $post)
            ->with('success', 'পোস্টটি প্রকাশিত হয়েছে!');
    }

    public function edit(Post $post)
    {
        return view('posts.edit', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required|max:200',
            'body' => 'required',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $post->update($data);

        return to_route('posts.show', $post)
            ->with('success', 'পরিবর্তন সংরক্ষিত হয়েছে।');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return to_route('posts.index')
            ->with('success', 'পোস্টটি মুছে ফেলা হয়েছে।');
    }
}
```

### ৩. resources/views/posts/_fields.blade.php

```html
<label class="block font-semibold mb-1">শিরোনাম</label>
<input type="text" name="title" value="{{ $post->title }}"
       class="w-full border rounded p-2 mb-4">

<label class="block font-semibold mb-1">ক্যাটাগরি</label>
<select name="category_id" class="w-full border rounded p-2 mb-4">
    <option value="">— বাছাই করুন —</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}"
            @selected($category->id == $post->category_id)>
            {{ $category->name }}
        </option>
    @endforeach
</select>

<label class="block font-semibold mb-1">লেখা</label>
<textarea name="body" rows="8"
          class="w-full border rounded p-2 mb-4">{{ $post->body }}</textarea>
```

### ৪. resources/views/posts/create.blade.php

```html
<x-layout title="নতুন পোস্ট">
    <h1 class="text-2xl font-bold mb-6">নতুন পোস্ট লিখুন</h1>

    <form method="POST" action="{{ route('posts.store') }}">
        @csrf
        @include('posts._fields')
        <button class="bg-red-600 text-white px-4 py-2 rounded">প্রকাশ করুন</button>
    </form>
</x-layout>
```

### ৫. resources/views/posts/edit.blade.php

```html
<x-layout title="সম্পাদনা">
    <h1 class="text-2xl font-bold mb-6">পোস্ট সম্পাদনা</h1>

    <form method="POST" action="{{ route('posts.update', $post) }}">
        @csrf
        @method('PUT')
        @include('posts._fields')
        <button class="bg-red-600 text-white px-4 py-2 rounded">সংরক্ষণ করুন</button>
    </form>
</x-layout>
```

### ৬. resources/views/posts/show.blade.php

```html
<div class="flex gap-3 my-4">
    <a href="{{ route('posts.edit', $post) }}"
       class="border px-3 py-1 rounded">সম্পাদনা</a>

    <form method="POST" action="{{ route('posts.destroy', $post) }}"
          onsubmit="return confirm('সত্যিই মুছে ফেলবেন?')">
        @csrf
        @method('DELETE')
        <button class="text-red-600 border px-3 py-1 rounded">মুছুন</button>
    </form>
</div>
```

### ৭.

```html
<a href="{{ route('posts.create') }}" class="bg-red-600 text-white px-4 py-2 rounded">
    + নতুন পোস্ট
</a>
```

### ৮. resources/views/components/layout.blade.php

```html
<main class="max-w-4xl mx-auto px-4 py-8">
    @if (session('success'))
        <x-alert>{{ session('success') }}</x-alert>
    @endif

    {{ $slot }}
</main>
```
