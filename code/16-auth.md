# অধ্যায় ১৬: অথেন্টিকেশন

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ১৬-এর সব কোড, বইয়ের ক্রমে।

### ১.

```bash
> Hash::make('secret123');
= "$2y$12$Qm9zZ1X0b2...kJ8eS"
> Hash::check('secret123', $hash);
= true
```

### ২. routes/web.php

```php
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])
        ->middleware('throttle:5,1');            // মিনিটে সর্বোচ্চ ৫ চেষ্টা
});

Route::post('/logout', [SessionController::class, 'destroy'])
    ->middleware('auth')->name('logout');
```

### ৩. টার্মিনাল

```bash
$ php artisan make:controller RegisterController
$ php artisan make:controller SessionController
```

### ৪. app/Http/Controllers/RegisterController.php

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create() { return view('auth.register'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create($data);      // পাসওয়ার্ড নিজেই হ্যাশ হবে

        Auth::login($user);               // সাথে সাথে লগইন

        return to_route('posts.index')
            ->with('success', "স্বাগতম, {$user->name}!");
    }
}
```

### ৫. resources/views/auth/register.blade.php

```html
<x-layout title="রেজিস্ট্রেশন">
    <h1 class="text-2xl font-bold mb-6">নতুন অ্যাকাউন্ট</h1>

    <form method="POST" action="/register" class="max-w-md space-y-4">
        @csrf
        <input name="name" value="{{ old('name') }}" placeholder="নাম"
               class="w-full border rounded p-2">
        <input name="email" type="email" value="{{ old('email') }}" placeholder="ইমেইল"
               class="w-full border rounded p-2">
        <input name="password" type="password" placeholder="পাসওয়ার্ড"
               class="w-full border rounded p-2">
        <input name="password_confirmation" type="password"
               placeholder="আবার পাসওয়ার্ড" class="w-full border rounded p-2">

        @if ($errors->any())
            <x-alert type="error">{{ $errors->first() }}</x-alert>
        @endif

        <button class="bg-red-600 text-white px-4 py-2 rounded">রেজিস্টার করুন</button>
    </form>
</x-layout>
```

### ৬. app/Http/Controllers/SessionController.php

```php
public function create() { return view('auth.login'); }

public function store(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $remember = $request->boolean('remember');

    if (Auth::attempt($credentials, $remember)) {
        $request->session()->regenerate();
        return redirect()->intended(route('posts.index'));
    }

    return back()
        ->withErrors(['email' => 'ইমেইল বা পাসওয়ার্ড সঠিক নয়।'])
        ->onlyInput('email');
}

public function destroy(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return to_route('home');
}
```

### ৭. app/Http/Controllers/PostController.php

```php
$post = $request->user()->posts()->create($data);
```

### ৮. resources/views/components/layout.blade.php

```html
@auth
    <span>{{ auth()->user()->name }}</span>
    <a href="{{ route('posts.create') }}">লিখুন</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button>লগআউট</button>
    </form>
@endauth

@guest
    <a href="{{ route('login') }}">লগইন</a>
    <a href="{{ route('register') }}">রেজিস্টার</a>
@endguest
```
