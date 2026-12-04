# অধ্যায় ০৯: MVC আর্কিটেকচার ও প্রজেক্ট শুরু

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ০৯-এর সব কোড, বইয়ের ক্রমে।

### ১. টার্মিনাল

```bash
$ php artisan make:controller PostController
```

### ২. app/Http/Controllers/PostController.php

```php
<?php

namespace App\Http\Controllers;

class PostController extends Controller
{
    private array $posts = [
        1 => ['title' => 'Laravel শেখা শুরু', 'author' => 'রহিম',
              'body' => 'আজ আমরা প্রথম Laravel প্রজেক্ট তৈরি করলাম। রাউট, কন্ট্রোলার আর ভিউ মিলে কাজ করে।'],
        2 => ['title' => 'Blade-এর জাদু', 'author' => 'সুমি',
              'body' => 'কম্পোনেন্ট দিয়ে একবার লেআউট লিখে সব পেজে ব্যবহার করা যায়।'],
        3 => ['title' => 'MVC কেন দরকার', 'author' => 'করিম',
              'body' => 'কোড আলাদা ভাগে রাখলে বড় প্রজেক্টও সহজে সামলানো যায়।'],
    ];

    public function index()
    {
        return view('posts.index', ['posts' => $this->posts]);
    }

    public function show(int $id)
    {
        abort_unless(isset($this->posts[$id]), 404);   // না থাকলে 404

        return view('posts.show', ['post' => $this->posts[$id]]);
    }
}
```

### ৩. routes/web.php

```php
<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{id}', [PostController::class, 'show'])
    ->whereNumber('id')->name('posts.show');
```

### ৪. resources/views/posts/index.blade.php

```html
<x-layout title="সব পোস্ট">
    <h1 class="text-3xl font-bold mb-6">সব পোস্ট</h1>

    @foreach ($posts as $id => $post)
        <article class="bg-white rounded shadow-sm p-5 mb-4">
            <h2 class="text-xl font-semibold">
                <a href="{{ route('posts.show', $id) }}" class="hover:text-red-600">
                    {{ $post['title'] }}
                </a>
            </h2>
            <p class="text-sm text-gray-500">লেখক: {{ $post['author'] }}</p>
            <p class="mt-2">{{ Str::limit($post['body'], 60) }}</p>
        </article>
    @endforeach
</x-layout>
```

### ৫. resources/views/posts/show.blade.php

```html
<x-layout :title="$post['title']">
    <a href="{{ route('posts.index') }}" class="text-sm text-red-600">← সব পোস্ট</a>
    <h1 class="text-3xl font-bold mt-2">{{ $post['title'] }}</h1>
    <p class="text-sm text-gray-500 mb-4">লেখক: {{ $post['author'] }}</p>
    <p class="leading-relaxed">{{ $post['body'] }}</p>
</x-layout>
```

### ৬.

```html
<a href="{{ route('posts.index') }}">পোস্ট</a>
```
