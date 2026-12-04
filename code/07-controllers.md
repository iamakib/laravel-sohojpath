# অধ্যায় ০৭: কন্ট্রোলার

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ০৭-এর সব কোড, বইয়ের ক্রমে।

### ১. টার্মিনাল

```bash
$ php artisan make:controller PageController
   INFO  Controller [app/Http/Controllers/PageController.php] created successfully.
```

### ২. app/Http/Controllers/PageController.php

```php
<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return 'কথা-তে স্বাগতম!';
    }

    public function about()
    {
        return 'কথা — বাংলায় লেখালেখির একটি প্ল্যাটফর্ম।';
    }
}
```

### ৩. routes/web.php

```php
<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
```

### ৪.

```php
// রাউট:  Route::get('/posts/{id}', [PostController::class, 'show']);

public function show(Request $request, string $id)
{
    $sort = $request->query('sort', 'new');
    return "পোস্ট {$id}, সাজানো: {$sort}";
}
```

### ৫. টার্মিনাল

```bash
$ php artisan make:controller PostController --resource
```

### ৬. routes/web.php

```php
use App\Http\Controllers\PostController;

Route::resource('posts', PostController::class);
```

### ৭.

```php
Route::resource('posts', PostController::class)->only(['index', 'show']);
Route::resource('posts', PostController::class)->except(['destroy']);
```

### ৮. টার্মিনাল

```bash
$ php artisan make:controller ContactController --invokable
```

### ৯.

```php
class ContactController extends Controller
{
    public function __invoke()
    {
        return 'যোগাযোগ: hello@kotha.test';
    }
}

// রাউটে মেথডের নাম দিতে হয় না:
Route::get('/contact', ContactController::class)->name('contact');
```

### ১০.

```php
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
});
```
