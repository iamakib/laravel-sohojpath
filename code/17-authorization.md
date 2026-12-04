# অধ্যায় ১৭: অথরাইজেশন

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ১৭-এর সব কোড, বইয়ের ক্রমে।

### ১. app/Providers/AppServiceProvider.php

```php
use App\Models\User;
use Illuminate\Support\Facades\Gate;

public function boot(): void
{
    Gate::define('access-admin', function (User $user) {
        return $user->email === 'admin@kotha.test';
    });
}
```

### ২.

```php
if (Gate::allows('access-admin')) { /* ... */ }   // হ্যাঁ/না জানা
Gate::authorize('access-admin');                   // না হলে সরাসরি 403
```

### ৩. টার্মিনাল

```bash
$ php artisan make:policy PostPolicy --model=Post
   INFO  Policy [app/Policies/PostPolicy.php] created successfully.
```

### ৪. app/Policies/PostPolicy.php

```php
<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;     // নিজের পোস্ট?
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }
}
```

### ৫. app/Http/Controllers/PostController.php

```php
public function edit(Post $post)
{
    Gate::authorize('update', $post);
    // ... আগের মতো
}

public function update(PostRequest $request, Post $post)
{
    Gate::authorize('update', $post);
    // ... আগের মতো
}

public function destroy(Post $post)
{
    Gate::authorize('delete', $post);
    // ... আগের মতো
}
```

### ৬.

```php
use Illuminate\Routing\Attributes\Controllers\Authorize;

#[Authorize('update', 'post')]
public function edit(Post $post) { /* ... */ }

#[Authorize('delete', 'post')]
public function destroy(Post $post) { /* ... */ }
```

### ৭. resources/views/posts/show.blade.php

```html
@can('update', $post)
    <a href="{{ route('posts.edit', $post) }}"
       class="border px-3 py-1 rounded">সম্পাদনা</a>
@endcan

@can('delete', $post)
    <form method="POST" action="{{ route('posts.destroy', $post) }}">
        @csrf
        @method('DELETE')
        <button class="text-red-600">মুছুন</button>
    </form>
@endcan
```
