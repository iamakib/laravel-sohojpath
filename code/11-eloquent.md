# অধ্যায় ১১: Eloquent ORM

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ১১-এর সব কোড, বইয়ের ক্রমে।

### ১. টার্মিনাল

```bash
$ php artisan make:model Category
$ php artisan make:model Post --factory
   INFO  Model [app/Models/Post.php] created successfully.
   INFO  Factory [database/factories/PostFactory.php] created successfully.
```

### ২. app/Models/Post.php

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'body', 'category_id', 'published_at'])]
class Post extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }
}
```

### ৩. app/Models/Category.php

```php
#[Fillable(['name', 'slug'])]
class Category extends Model
{
    //
}
```

### ৪.

```php
  protected $fillable = ['title', 'slug', 'body', 'category_id', 'published_at'];
  
```

### ৫.

```php
$post->published_at->format('d M Y');   // 05 Dec 2026
$post->published_at->diffForHumans();   // 3 days ago
```

### ৬.

```bash
$ php artisan tinker
> $post = App\Models\Post::create(['title' => 'প্রথম পোস্ট',
    'slug' => 'first-post', 'body' => 'হ্যালো!', 'user_id' => 1]);
# এরর: NOT NULL constraint failed: posts.user_id
# user_id ফিলেবল নয়, তাই বাদ পড়েছে — নিচের মতো করুন
> $post = new App\Models\Post(['title' => 'প্রথম পোস্ট',
    'slug' => 'first-post', 'body' => 'হ্যালো!']);
> $post->user_id = 1;
> $post->save();
= true
> App\Models\Post::count();
= 1
```

### ৭.

```php
// প্রকাশিত পোস্ট, নতুনগুলো আগে
$posts = Post::whereNotNull('published_at')
    ->orderBy('published_at', 'desc')
    ->get();

Post::where('category_id', 2)->count();               // গণনা
Post::where('views', '>', 100)->take(5)->get();      // প্রথম ৫টি
Post::where('title', 'like', '%Laravel%')->get();    // লেখার ভেতরে খোঁজা
Post::firstWhere('slug', 'first-post');              // প্রথম মিল
Post::latest()->first();                             // সবচেয়ে নতুন
Post::whereIn('id', [1, 2, 3])->pluck('title');      // শুধু শিরোনামগুলো
```

### ৮.

```php
$posts = Post::latest()->paginate(5);     // প্রতি পেজে ৫টি
```

### ৯.

```html
{{ $posts->links() }}
```

### ১০. database/factories/PostFactory.php

```php
public function definition(): array
{
    $title = fake()->unique()->sentence(4);

    return [
        'user_id'      => User::factory(),
        'category_id'  => Category::inRandomOrder()->value('id'),
        'title'        => $title,
        'slug'         => Str::slug($title),
        'body'         => fake()->paragraphs(4, true),
        'published_at' => fake()->optional(0.8)->dateTimeBetween('-1 year'),
    ];
}
```

### ১১. database/seeders/DatabaseSeeder.php

```php
public function run(): void
{
    User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);
    $this->call(CategorySeeder::class);

    $writers = User::factory(3)->create();
    Post::factory(30)->recycle($writers)->create();
}
```

### ১২. টার্মিনাল

```bash
$ php artisan migrate:fresh --seed
```

### ১৩. app/Http/Controllers/PostController.php

```php
<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(5);

        return view('posts.index', ['posts' => $posts]);
    }

    public function show(Post $post)
    {
        return view('posts.show', ['post' => $post]);
    }
}
```

### ১৪. routes/web.php

```php
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
```

### ১৫. resources/views/posts/index.blade.php

```html
<x-layout title="সব পোস্ট">
    <h1 class="text-3xl font-bold mb-6">সব পোস্ট</h1>

    @foreach ($posts as $post)
        <article class="bg-white rounded shadow-sm p-5 mb-4">
            <h2 class="text-xl font-semibold">
                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
            </h2>
            <p class="text-gray-500">{{ $post->published_at->diffForHumans() }}</p>
            <p class="mt-2">{{ Str::limit($post->body, 120) }}</p>
        </article>
    @endforeach

    {{ $posts->links() }}
</x-layout>
```
