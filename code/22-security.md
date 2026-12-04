# অধ্যায় ২২: নিরাপত্তার সেরা অভ্যাস

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ২২-এর সব কোড, বইয়ের ক্রমে।

### ১.

```html
{{ $comment->body }}     {{-- নিরাপদ: <script> হয়ে যায় &lt;script&gt; --}}
{!! $comment->body !!}   {{-- বিপজ্জনক: ব্যবহারকারীর লেখায় কখনো নয় --}}
```

### ২.

```php
// ভুল: বিপজ্জনক — ইনপুট: ' OR 1=1 --
DB::select("SELECT * FROM users WHERE email = '" . $request->email . "'");

// সঠিক: নিরাপদ — Eloquent/কোয়েরি বিল্ডার মান আলাদাভাবে পাঠায় (bindings)
User::where('email', $request->email)->first();

// সঠিক: কাঁচা SQL লাগলে ? প্লেসহোল্ডার
DB::select('SELECT * FROM users WHERE email = ?', [$request->email]);
```

### ৩.

```php
Post::create($request->all());          // ভুল: যা আসবে সব — user_id, views...
Post::create($request->validated());    // সঠিক: শুধু যাচাই হওয়া ঘর
```

### ৪.

```php
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

RateLimiter::for('comments', function (Request $request) {
    return Limit::perMinute(3)->by($request->user()?->id ?: $request->ip());
});

// রাউটে:  ->middleware('throttle:comments')
```
