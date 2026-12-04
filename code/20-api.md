# অধ্যায় ২০: REST API তৈরি

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ২০-এর সব কোড, বইয়ের ক্রমে।

### ১. টার্মিনাল

```bash
$ php artisan install:api
   INFO  Published API routes file.
   INFO  API scaffolding installed. Please add the [Laravel\Sanctum\HasApiTokens] trait to your User model.
```

### ২. টার্মিনাল

```bash
$ php artisan make:controller Api/PostController --api --model=Post
$ php artisan make:resource PostResource
```

### ৩. app/Http/Resources/PostResource.php

```php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'body' => $this->body,
            'cover_url' => $this->cover ? Storage::url($this->cover) : null,
            'author' => $this->whenLoaded('user', fn () => $this->user->name),
            'category' => $this->whenLoaded('category', fn () => $this->category?->name),
            'published_at' => $this->published_at?->toIso8601String(),
        ];
    }
}
```

### ৪. app/Http/Controllers/Api/PostController.php

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;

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

    // store, update, destroy — পরের অধ্যায়ে, টোকেনসহ
}
```

### ৫. routes/api.php

```php
use App\Http\Controllers\Api\PostController;

Route::apiResource('posts', PostController::class)->only(['index', 'show'])
    ->names('api.posts');          // রাউটের নাম: api.posts.index, api.posts.show
```

### ৬. GET /api/posts — রেসপন্স

```json
{
    "data": [
        {
            "id": 31,
            "title": "আমার প্রথম পোস্ট",
            "slug": "...-1764921600",
            "body": "...",
            "cover_url": "/storage/covers/x7Kp2.jpg",
            "author": "Test User",
            "category": "প্রযুক্তি",
            "published_at": "2026-12-05T10:00:00+00:00"
        }
    ],
    "links": { "first": "...?page=1", "next": "...?page=2", ... },
    "meta": { "current_page": 1, "per_page": 10, "total": 31, ... }
}
```

### ৭. api.http

```http
### সব পোস্ট
GET http://kotha.test/api/posts?page=2
Accept: application/json

### একটি পোস্ট (না থাকলে 404 JSON)
GET http://kotha.test/api/posts/9999
Accept: application/json
```

### ৮.

```bash
$ curl -H "Accept: application/json" http://kotha.test/api/posts/9999
{"message":"No query results for model [App\\Models\\Post] 9999"}
```
