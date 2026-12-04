# অধ্যায় ১৪: ফর্ম হ্যান্ডলিং ও ভ্যালিডেশন

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ১৪-এর সব কোড, বইয়ের ক্রমে।

### ১.

```php
'title' => 'required|string|max:200',
'title' => ['required', 'string', 'max:200'],      // একই অর্থ
```

### ২.

```php
  use Illuminate\Validation\Rule;

  'slug' => ['required', Rule::unique('posts')->ignore($post)],
  
```

### ৩. resources/views/posts/_fields.blade.php

```html
<label class="block font-semibold mb-1">শিরোনাম</label>
<input type="text" name="title" value="{{ old('title', $post->title) }}"
       class="w-full border rounded p-2 @error('title') border-red-500 @enderror">
@error('title')
    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
@enderror

<select name="category_id" class="w-full border rounded p-2 mt-4">
    <option value="">— বাছাই করুন —</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}"
            @selected(old('category_id', $post->category_id) == $category->id)>
            {{ $category->name }}
        </option>
    @endforeach
</select>

<textarea name="body" rows="8"
    class="w-full border rounded p-2 mt-4">{{ old('body', $post->body) }}</textarea>
@error('body')
    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
@enderror
```

### ৪.

```html
@if ($errors->any())
    <x-alert type="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif
```

### ৫. টার্মিনাল

```bash
$ php artisan make:request PostRequest
   INFO  Request [app/Http/Requests/PostRequest.php] created successfully.
```

### ৬. app/Http/Requests/PostRequest.php

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // ডিফল্ট false — অধ্যায় ১৭-এ অনুমতি যাচাই করব
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'min:20'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'body.min' => 'লেখাটি অন্তত :min অক্ষরের হতে হবে — আরেকটু লিখুন!',
        ];
    }
}
```

### ৭. app/Http/Controllers/PostController.php

```php
use App\Http\Requests\PostRequest;

public function store(PostRequest $request)
{
    $data = $request->validated();
    $data['slug'] = Str::slug($data['title']) . '-' . time();
    $data['published_at'] = now();
    // ... আগের মতো
}

public function update(PostRequest $request, Post $post)
{
    $post->update($request->validated());
    // ... আগের মতো
}
```

### ৮. টার্মিনাল

```bash
$ php artisan lang:publish
```

### ৯. lang/bn/validation.php

```php
<?php

return [
    'required' => ':attribute ফিল্ডটি আবশ্যক।',
    'email' => ':attribute একটি বৈধ ইমেইল ঠিকানা হতে হবে।',
    'unique' => 'এই :attribute আগেই ব্যবহৃত হয়েছে।',
    'max' => [
        'string' => ':attribute :max অক্ষরের বেশি হতে পারবে না।',
        'file' => ':attribute :max কিলোবাইটের বেশি হতে পারবে না।',
    ],
    // ... বাকি রুলগুলো

    'attributes' => [
        'title' => 'শিরোনাম',
        'body' => 'লেখা',
        'email' => 'ইমেইল',
        'password' => 'পাসওয়ার্ড',
    ],
];
```

### ১০. .env

```ini
APP_LOCALE=bn
APP_FALLBACK_LOCALE=en
```
