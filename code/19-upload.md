# অধ্যায় ১৯: ফাইল আপলোড ও স্টোরেজ

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ১৯-এর সব কোড, বইয়ের ক্রমে।

### ১. টার্মিনাল

```bash
$ php artisan storage:link
   INFO  The [public/storage] link has been connected to [storage/app/public].
```

### ২. টার্মিনাল

```bash
$ php artisan make:migration add_cover_to_posts_table
```

### ৩.

```php
Schema::table('posts', function (Blueprint $table) {
    $table->string('cover')->nullable()->after('body');   // ফাইলের পথ
});
// down(): $table->dropColumn('cover');
```

### ৪. resources/views/posts/_fields.blade.php

```html
<label class="block font-semibold mb-1 mt-4">কভার ছবি (ঐচ্ছিক)</label>
<input type="file" name="cover" accept="image/*" class="mb-2">
@error('cover')
    <p class="text-red-600 text-sm">{{ $message }}</p>
@enderror
```

### ৫. resources/views/posts/create.blade.php

```html
<form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
```

### ৬.

```php
'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],  // সর্বোচ্চ 2 MB
```

### ৭. app/Http/Controllers/PostController.php

```php
public function store(PostRequest $request)
{
    $data = $request->validated();
    if ($request->hasFile('cover')) {
        $data['cover'] = $request->file('cover')->store('covers', 'public');
    }
    // ... slug, published_at, create() আগের মতো
}
```

### ৮.

```php
use Illuminate\Support\Facades\Storage;

// update() মেথডে, $post->update(...)-এর আগে:
if ($request->hasFile('cover')) {
    if ($post->cover) {
        Storage::disk('public')->delete($post->cover);
    }
    $data['cover'] = $request->file('cover')->store('covers', 'public');
}
```

### ৯. resources/views/posts/show.blade.php

```html
@if ($post->cover)
    <img src="{{ Storage::url($post->cover) }}" alt="{{ $post->title }}"
         class="w-full h-64 object-cover rounded mb-6">
@endif
```
