# অধ্যায় ১৫: মিডলওয়্যার

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ১৫-এর সব কোড, বইয়ের ক্রমে।

### ১.

```php
Route::get('/dashboard', DashboardController::class)->middleware('auth');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/settings', [SettingsController::class, 'edit']);
    Route::put('/settings', [SettingsController::class, 'update']);
});
```

### ২. টার্মিনাল

```bash
$ php artisan make:middleware AddResponseTime
   INFO  Middleware [app/Http/Middleware/AddResponseTime.php] created successfully.
```

### ৩. app/Http/Middleware/AddResponseTime.php

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AddResponseTime
{
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);              // কন্ট্রোলারের আগে

        $response = $next($request);           // সামনে এগিয়ে দাও

        $ms = round((microtime(true) - $start) * 1000);
        $response->headers->set('X-Response-Time', $ms . 'ms');   // পরে

        return $response;
    }
}
```

### ৪. bootstrap/app.php

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->web(append: [
        \App\Http\Middleware\AddResponseTime::class,   // সব web রাউটে
    ]);

    $middleware->alias(['role' => \App\Http\Middleware\EnsureRole::class]);
})
```

### ৫.

```php
public function handle(Request $request, Closure $next, string $role): Response
{
    if ($request->user()?->role !== $role) {
        abort(403, 'এই পেজে আপনার প্রবেশাধিকার নেই।');
    }

    return $next($request);
}

// রাউটে:
Route::get('/admin', AdminController::class)->middleware(['auth', 'role:admin']);
```

### ৬. app/Http/Controllers/PostController.php

```php
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth', except: ['index', 'show'])]
class PostController extends Controller
{
    // index ও show সবার জন্য; বাকি সব শুধু লগইন করা ব্যবহারকারীর জন্য
}
```
