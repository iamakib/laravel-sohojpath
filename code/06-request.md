# অধ্যায় ০৬: রিকোয়েস্ট ও রেসপন্স

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ০৬-এর সব কোড, বইয়ের ক্রমে।

### ১. routes/web.php

```php
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/search', function (Request $request) {
    $q    = $request->query('q', '');       // ?q=... না থাকলে ''
    $page = $request->integer('page', 1);   // সংখ্যা হিসেবে, ডিফল্ট 1

    return "আপনি খুঁজছেন: \"{$q}\" — পৃষ্ঠা {$page}";
});
```

### ২. routes/web.php

```php
// ১. স্ট্রিং → HTML রেসপন্স (স্ট্যাটাস 200)
Route::get('/hello', fn () => 'হ্যালো!');

// ২. অ্যারে → স্বয়ংক্রিয় JSON
Route::get('/stats', fn () => ['posts' => 12, 'users' => 4]);

// ৩. ভিউ (Blade টেমপ্লেট) — পরের অধ্যায়গুলোতে বিস্তারিত
Route::get('/', fn () => view('welcome'));

// ৪. নিজের মতো স্ট্যাটাস কোড ও হেডারসহ
Route::get('/teapot', function () {
    return response('আমি একটি চায়ের কেটলি', 418)
        ->header('Content-Type', 'text/plain; charset=UTF-8');
});

// ৫. স্পষ্টভাবে JSON ও স্ট্যাটাস কোড
Route::get('/api/status', function () {
    return response()->json(['status' => 'ok', 'time' => now()], 200);
});
```

### ৩.

```php
return redirect('/posts');                       // URL দিয়ে
return redirect()->route('posts.show', 5);       // নেমড রাউট দিয়ে
return to_route('posts.show', 5);                // একই কাজ, সংক্ষেপে
return back();                                   // আগের পেজে ফেরত

return redirect()->route('posts.index')
    ->with('success', 'পোস্টটি প্রকাশিত হয়েছে!');  // ফ্ল্যাশ মেসেজসহ

return back()->withInput();   // ফর্মের পুরোনো ইনপুটসহ ফেরত (অধ্যায় ১৪)
```

### ৪.

```php
Route::get('/posts/{id}', function (string $id) {
    if ($id > 100) {
        abort(404);                           // "Not Found" পেজ
    }
    return "পোস্ট নং {$id}";
});

abort(403, 'এই পেজ দেখার অনুমতি আপনার নেই।');  // Forbidden, নিজের বার্তাসহ
```
