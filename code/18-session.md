# অধ্যায় ১৮: সেশন, ফ্ল্যাশ মেসেজ ও এরর হ্যান্ডলিং

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ১৮-এর সব কোড, বইয়ের ক্রমে।

### ১. app/Http/Controllers/PostController.php

```php
public function show(Request $request, Post $post)
{
    $viewed = $request->session()->get('viewed_posts', []);

    if (! in_array($post->id, $viewed)) {
        $post->increment('views');
        $request->session()->push('viewed_posts', $post->id);
    }
    // ... আগের মতো load() ও view()
}
```

### ২.

```php
session()->flash('success', 'প্রোফাইল হালনাগাদ হয়েছে।');
session()->reflash();          // সব ফ্ল্যাশ ডেটা আরও এক রিকোয়েস্ট রাখো
session()->now('info', '...'); // শুধু এই রিকোয়েস্টেই
```

### ৩. resources/views/errors/404.blade.php

```html
<x-layout title="পাওয়া যায়নি">
    <div class="text-center py-20">
        <p class="text-6xl font-bold text-red-600">৪০৪</p>
        <h1 class="text-2xl mt-4">দুঃখিত, পেজটি খুঁজে পাওয়া যায়নি।</h1>
        <a href="{{ route('home') }}" class="underline mt-6 inline-block">হোমে ফিরুন</a>
    </div>
</x-layout>
```

### ৪.

```php
->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->render(function (PaymentFailedException $e, Request $request) {
        return back()->with('error', 'পেমেন্ট ব্যর্থ হয়েছে, আবার চেষ্টা করুন।');
    });
})
```

### ৫.

```php
use Illuminate\Support\Facades\Log;

Log::info('নতুন পোস্ট প্রকাশিত', ['post_id' => $post->id, 'user' => $user->id]);
Log::warning('ব্যর্থ লগইন চেষ্টা', ['email' => $request->email]);
Log::error('পেমেন্ট গেটওয়ে সাড়া দিচ্ছে না');

try {
    // ঝুঁকিপূর্ণ কাজ
} catch (\Throwable $e) {
    report($e);            // লগে লিখে কাজ চালিয়ে যাও
}
```
