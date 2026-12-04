# অধ্যায় ১২: Eloquent রিলেশনশিপ

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ১২-এর সব কোড, বইয়ের ক্রমে।

### ১. app/Models/Post.php

```php
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

// class Post-এর ভেতরে:
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}
public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}
public function comments(): HasMany
{
    return $this->hasMany(Comment::class);
}
public function tags(): BelongsToMany
{
    return $this->belongsToMany(Tag::class);
}
```

### ২. app/Models/User.php

```php
use Illuminate\Database\Eloquent\Relations\HasMany;

public function posts(): HasMany
{
    return $this->hasMany(Post::class);
}
```

### ৩.

```bash
> $post = App\Models\Post::first();
> $post->user->name;              # প্রপার্টি হিসেবে: সম্পর্কিত মডেল
= "Test User"
> $post->category?->name;         # ক্যাটাগরি না থাকলে null
> $user = App\Models\User::find(2);
> $user->posts->count();          # প্রপার্টি: কালেকশন
= 10
> $user->posts()->where('views', '>', 50)->get();   # মেথড: কোয়েরি চালানো যায়
```

### ৪.

```php
$user->posts()->create([
    'title' => 'নতুন পোস্ট', 'slug' => 'notun-post', 'body' => '...',
]);   // user_id = $user->id স্বয়ংক্রিয়ভাবে
```

### ৫. টার্মিনাল

```bash
$ php artisan make:model Comment -mf
```

### ৬. database/migrations/..._create_comments_table.php

```php
Schema::create('comments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('post_id')->constrained()->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->text('body');
    $table->timestamps();
});
```

### ৭. app/Models/Comment.php

```php
#[Fillable(['body'])]
class Comment extends Model
{
    use HasFactory;

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
```

### ৮. টার্মিনাল

```bash
$ php artisan make:model Tag -m
$ php artisan make:migration create_post_tag_table
```

### ৯. database/migrations/..._create_post_tag_table.php

```php
Schema::create('post_tag', function (Blueprint $table) {
    $table->foreignId('post_id')->constrained()->cascadeOnDelete();
    $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
    $table->primary(['post_id', 'tag_id']);   // একই জোড়া দুবার নয়
});
```

### ১০.

```php
$post->tags()->attach([1, 3]);     // ট্যাগ ১ ও ৩ যুক্ত করো
$post->tags()->detach(3);          // ট্যাগ ৩ সরাও
$post->tags()->sync([2, 4]);       // ঠিক এই দুটি থাকবে, বাকি সব সরবে
$post->tags->pluck('name');        // পোস্টের ট্যাগগুলোর নাম
```

### ১১.

```html
@foreach ($posts as $post)
    {{ $post->title }} — {{ $post->user->name }}
@endforeach
```

### ১২.

```php
$posts = Post::with(['user', 'category'])->latest()->paginate(5);
// মোট ৩টি কোয়েরি: posts, users, categories — পোস্ট যতই হোক
```

### ১৩.

```php
  Model::preventLazyLoading(! app()->isProduction());
  
```

### ১৪. app/Http/Controllers/PostController.php

```php
public function index()
{
    $posts = Post::with(['user', 'category'])
        ->withCount('comments')
        ->whereNotNull('published_at')
        ->latest('published_at')
        ->paginate(5);

    return view('posts.index', ['posts' => $posts]);
}

public function show(Post $post)
{
    $post->load(['user', 'category', 'comments.user']);

    return view('posts.show', ['post' => $post]);
}
```

### ১৫.

```html
<p class="text-sm text-gray-500">
    {{ $post->user->name }} · {{ $post->category?->name ?? 'অশ্রেণীভুক্ত' }}
    · {{ $post->comments_count }} মন্তব্য
</p>
```

### ১৬. resources/views/posts/show.blade.php

```html
<h2 class="text-xl font-bold mt-8 mb-3">
    মন্তব্য ({{ $post->comments->count() }})
</h2>

@forelse ($post->comments as $comment)
    <div class="border-l-4 border-red-200 pl-3 mb-3">
        <p>{{ $comment->body }}</p>
        <p class="text-xs text-gray-500">
            — {{ $comment->user->name }}, {{ $comment->created_at->diffForHumans() }}
        </p>
    </div>
@empty
    <p class="text-gray-500">এখনো কোনো মন্তব্য নেই।</p>
@endforelse
```

### ১৭.

```php
Comment::factory(60)->recycle($writers)->recycle(Post::all())->create();
```
