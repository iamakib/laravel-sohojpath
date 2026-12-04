# অধ্যায় ০৫: রাউটিং

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ০৫-এর সব কোড, বইয়ের ক্রমে।

### ১. routes/web.php

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
```

### ২. routes/web.php

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return 'কথা — বাংলায় লেখালেখির একটি প্ল্যাটফর্ম।';
});

Route::get('/api-demo', function () {
    return [
        'app'     => 'Kotha',
        'version' => 1,
    ];
});
```

### ৩.

```php
Route::get('/posts', $callback);          // পোস্টের তালিকা দেখা
Route::post('/posts', $callback);         // নতুন পোস্ট সংরক্ষণ
Route::put('/posts/{id}', $callback);     // পুরো পোস্ট হালনাগাদ
Route::patch('/posts/{id}', $callback);   // আংশিক হালনাগাদ
Route::delete('/posts/{id}', $callback);  // পোস্ট মুছে ফেলা

Route::match(['get', 'post'], '/search', $callback); // একাধিক মেথড
Route::any('/ping', $callback);                       // যেকোনো মেথড
```

### ৪. routes/web.php

```php
Route::get('/posts/{id}', function (string $id) {
    return "আপনি {$id} নম্বর পোস্টটি দেখছেন";
});

// একাধিক প্যারামিটার
Route::get('/posts/{post}/comments/{comment}', function (string $post, string $comment) {
    return "পোস্ট {$post}-এর মন্তব্য নং {$comment}";
});

// ঐচ্ছিক প্যারামিটার: নামের শেষে ? এবং ডিফল্ট মান
Route::get('/greet/{name?}', function (?string $name = 'অতিথি') {
    return "স্বাগতম, {$name}!";
});
```

### ৫.

```php
Route::get('/posts/{id}', function (string $id) {
    return "পোস্ট নং {$id}";
})->whereNumber('id');                         // শুধু সংখ্যা

Route::get('/users/{username}', function (string $username) {
    return "প্রোফাইল: {$username}";
})->where('username', '[a-z0-9_]+');           // রেগুলার এক্সপ্রেশন
```

### ৬. routes/web.php

```php
Route::get('/about-us', function () {
    return 'আমাদের সম্পর্কে';
})->name('about');

Route::get('/posts/{id}', function (string $id) {
    return "পোস্ট নং {$id}";
})->name('posts.show');
```

### ৭.

```php
route('about');                    // http://localhost:8000/about-us
route('posts.show', ['id' => 5]);  // http://localhost:8000/posts/5
route('posts.show', 5);            // একই ফল — সংক্ষিপ্ত রূপ

return redirect()->route('about'); // ওই রাউটে পাঠিয়ে দেওয়া
```

### ৮. routes/web.php

```php
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return 'অ্যাডমিন ড্যাশবোর্ড';
    })->name('dashboard');          // URL: /admin/dashboard, নাম: admin.dashboard

    Route::get('/users', function () {
        return 'সব ব্যবহারকারী';
    })->name('users');              // URL: /admin/users, নাম: admin.users
});
```

### ৯.

```php
Route::view('/contact', 'contact');                 // সরাসরি contact ভিউ
Route::view('/terms', 'terms', ['year' => 2026]);   // ভিউতে ডেটাসহ

Route::redirect('/blog', '/posts');                 // 302 রিডাইরেক্ট
Route::permanentRedirect('/old-about', '/about-us');  // 301 (স্থায়ী)

// কোনো রাউট না মিললে — অবশ্যই ফাইলের একদম শেষে লিখুন
Route::fallback(function () {
    return 'দুঃখিত, পেজটি খুঁজে পাওয়া যায়নি।';
});
```

### ১০. টার্মিনাল

```bash
$ php artisan route:list --except-vendor
  GET|HEAD  /  ........................................................
  GET|HEAD  about-us  ....................................... about
  GET|HEAD  admin/dashboard  ...................... admin.dashboard
  GET|HEAD  posts/{id}  .................................. posts.show
```
