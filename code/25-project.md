# অধ্যায় ২৫: সম্পূর্ণ প্রজেক্ট: “কথা” ব্লগ

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ২৫-এর সব কোড, বইয়ের ক্রমে।

### ১.

```text
kotha/
└── app/
    ├── Http/Controllers/
    │   ├── Api/AuthController.php
    │   ├── Api/PostController.php
    │   ├── CommentController.php
    │   ├── PageController.php
    │   ├── PostController.php
    │   ├── RegisterController.php
    │   └── SessionController.php
    ├── Http/Middleware/
    │   └── AddResponseTime.php
    ├── Http/Requests/PostRequest.php
    ├── Http/Resources/PostResource.php
    ├── Models/  Category Comment
    │            Post Tag User
    ├── Policies/PostPolicy.php
    └── Providers/AppServiceProvider.php
```

### ২.

```text
kotha/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── lang/bn/validation.php
├── resources/views/
│   ├── auth/  (login, register)
│   ├── components/  (layout, alert)
│   ├── errors/404.blade.php
│   └── posts/  (index, show, create,
│                edit, _fields)
├── routes/
│   ├── api.php
│   └── web.php
├── storage/app/public/covers/
└── tests/Feature/PostTest.php
```

### ৩. routes/web.php

```php
<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

Route::resource('posts', PostController::class);   // auth: কন্ট্রোলারের অ্যাট্রিবিউটে

Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
    ->middleware(['auth', 'throttle:comments'])->name('comments.store');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/logout', [SessionController::class, 'destroy'])
    ->middleware('auth')->name('logout');
```

### ৪. app/Http/Controllers/PostController.php

```php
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
```

### ৫. টার্মিনাল

```bash
$ php artisan make:controller CommentController
```

### ৬. app/Http/Controllers/CommentController.php

```php
<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:1000'],
        ]);

        $comment = new Comment($data);
        $comment->user()->associate($request->user());   // user_id ফিলেবল নয়
        $post->comments()->save($comment);               // post_id বসবে

        return back()->with('success', 'মন্তব্য যোগ হয়েছে।');
    }
}
```

### ৭. resources/views/posts/show.blade.php

```html
@auth
    <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-6">
        @csrf
        <textarea name="body" rows="3" class="w-full border rounded p-2"
                  placeholder="আপনার মতামত লিখুন...">{{ old('body') }}</textarea>
        @error('body') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        <button class="bg-red-600 text-white px-3 py-1 rounded mt-2">মন্তব্য করুন</button>
    </form>
@else
    <p class="mb-6"><a href="{{ route('login') }}" class="underline">লগইন করে</a> মন্তব্য করুন।</p>
@endauth
```

### ৮. টার্মিনাল

```bash
$ git clone <রিপোজিটরির ঠিকানা> kotha && cd kotha
$ composer install
$ cp .env.example .env
$ php artisan key:generate
$ php artisan migrate --seed          # টেবিল ও নমুনা ডেটা
$ php artisan storage:link
$ npm install
$ composer run dev                    # http://localhost:8000
```
