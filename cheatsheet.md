# চিটশিট — লারাভেল সহজপাঠ

Laravel 13-এর সবচেয়ে বেশি দরকারি কমান্ড ও কোড, এক জায়গায়। বইয়ের অধ্যায় ২৭ থেকে।

## Artisan: প্রজেক্ট

| কমান্ড | কাজ |
|---|---|
| `laravel new app` | নতুন প্রজেক্ট |
| `composer run dev` | সার্ভার + Vite + কিউ + লগ |
| `php artisan serve` | শুধু ডেভেলপমেন্ট সার্ভার |
| `php artisan tinker` | ইন্টারঅ্যাকটিভ শেল |
| `php artisan route:list` | সব রাউট |
| `php artisan about` | প্রজেক্টের সারসংক্ষেপ |
| `php artisan optimize` | প্রোডাকশন ক্যাশ |
| `php artisan optimize:clear` | সব ক্যাশ মুছুন |
| `php artisan down` / `up` | মেইনটেন্যান্স মোড |
| `php artisan test` | টেস্ট চালান |
| `php artisan pail` | লাইভ লগ |

## Artisan: তৈরি (`make:`)

| কমান্ড | তৈরি করে |
|---|---|
| `make:model Post -mfsc` | মডেল + মাইগ্রেশন, ফ্যাক্টরি, সিডার, কন্ট্রোলার |
| `make:controller X --resource` | ৭ মেথডের কন্ট্রোলার |
| `make:controller X --api` | ৫ মেথডের API কন্ট্রোলার |
| `make:migration create_x_table` | মাইগ্রেশন |
| `make:request StoreXRequest` | ফর্ম রিকোয়েস্ট |
| `make:policy XPolicy --model=X` | পলিসি |
| `make:middleware X` | মিডলওয়্যার |
| `make:resource XResource` | API রিসোর্স |
| `make:view posts.index` | Blade ভিউ |
| `make:seeder` / `make:factory` | সিডার / ফ্যাক্টরি |
| `make:test XTest` | টেস্ট (Pest) |

## ডেটাবেস কমান্ড

| কমান্ড | কাজ |
|---|---|
| `migrate` | বাকি মাইগ্রেশন চালান |
| `migrate:status` | অবস্থা দেখুন |
| `migrate:rollback` | শেষ ব্যাচ ফেরত |
| `migrate:fresh --seed` | সব মুছে নতুন করে + সিড |
| `db:seed` | সিডার চালান |
| `db:show` | সংযোগ ও টেবিল |

## Composer ও npm

| কমান্ড | কাজ |
|---|---|
| `composer install` | `composer.lock` অনুযায়ী প্যাকেজ |
| `composer require vendor/pkg` | নতুন প্যাকেজ |
| `composer update` | প্যাকেজ হালনাগাদ |
| `composer dump-autoload` | অটোলোড নতুন করে |
| `composer audit` | নিরাপত্তা-ত্রুটি খোঁজা |
| `npm install` / `npm run dev` | JS প্যাকেজ / Vite চালু |
| `npm run build` | প্রোডাকশন CSS/JS |

## রাউট

| কোড | অর্থ |
|---|---|
| `Route::get('/x', fn () => ...)` | ক্লোজার রাউট |
| `Route::get('/x', [XController::class, 'm'])` | কন্ট্রোলার মেথড |
| `Route::resource('posts', PC::class)` | ৭টি CRUD রাউট |
| `Route::apiResource(...)` | ৫টি API রাউট |
| `->name('posts.show')` | নাম দেওয়া |
| `->middleware('auth')` | মিডলওয়্যার |
| `->whereNumber('id')` | প্যারামিটারের শর্ত |
| `Route::view('/about', 'about')` | শুধু ভিউ |
| `Route::redirect('/old', '/new')` | রিডাইরেক্ট |
| `route('posts.show', $post)` | নাম থেকে URL |

## Blade

| কোড | কাজ |
|---|---|
| `{{ $x }}` / `{!! $x !!}` | এস্কেপসহ / ছাড়া |
| `@if` `@elseif` `@else` `@endif` | শর্ত |
| `@foreach` / `@forelse ... @empty` | লুপ; খালি হলে বিকল্প |
| `$loop->first`, `$loop->iteration` | লুপের তথ্য |
| `@auth` / `@guest` | লগইন অবস্থা |
| `@can('update', $post)` | অনুমতি |
| `@csrf`, `@method('PUT')` | ফর্মের টোকেন, মেথড |
| `@error('f') {{ $message }} @enderror` | ফিল্ডের এরর |
| `old('title', $default)` | আগের ইনপুট |
| `@include('partials.x')` | পার্শিয়াল |
| `<x-layout>` / `{{ $slot }}` | কম্পোনেন্ট / স্লট |
| `@props(['title' => ''])` | কম্পোনেন্টের প্রপ |
| `@selected(...)` `@checked(...)` | ফর্মের অবস্থা |
| `@vite([...])` | CSS/JS যুক্ত করা |

## Eloquent

| কোড | কাজ |
|---|---|
| `Post::all()` / `::find(1)` | সব / আইডি দিয়ে |
| `Post::findOrFail(1)` | না পেলে 404 |
| `Post::where('a', 'b')->get()` | শর্তসহ সব |
| `->first()` / `->count()` | প্রথমটি / সংখ্যা |
| `->latest()` / `->orderBy('x')` | সাজানো |
| `->paginate(10)` | পেজিনেশন |
| `->pluck('title')` | একটি কলামের তালিকা |
| `Post::create([...])` | তৈরি (ফিলেবল) |
| `$post->update([...])` | হালনাগাদ |
| `$post->delete()` | মুছে ফেলা |
| `$post->increment('views')` | সংখ্যা বাড়ানো |
| `Post::with('user')` | ইগার লোড |
| `->withCount('comments')` | সম্পর্কের সংখ্যা |
| `$user->posts()->create([...])` | সম্পর্কের মাধ্যমে তৈরি |
| `$post->tags()->sync([1, 2])` | পিভট হালনাগাদ |

## সম্পর্ক

| মেথড | যখন |
|---|---|
| `hasOne(Profile::class)` | ১:১, অন্য টেবিলে ফরেন কী |
| `hasMany(Post::class)` | ১:অনেক |
| `belongsTo(User::class)` | এই টেবিলে ফরেন কী |
| `belongsToMany(Tag::class)` | অনেক:অনেক (পিভট) |

## মাইগ্রেশন কলাম

| কোড | অর্থ |
|---|---|
| `$table->id()` | প্রাইমারি কী |
| `string('x', 100)` / `text('x')` | ছোট / বড় লেখা |
| `integer` `boolean` `decimal` | সংখ্যা, হ্যাঁ/না, দশমিক |
| `timestamp('x')` / `timestamps()` | সময় / তৈরি ও হালনাগাদের সময় |
| `foreignId('user_id')->constrained()` | ফরেন কী |
| `->cascadeOnDelete()` | মূল মুছলে এটিও |
| `->nullable()` `->default(0)` `->unique()` | মডিফায়ার |

## ভ্যালিডেশন রুল

| রুল | অর্থ |
|---|---|
| `required` / `nullable` | আবশ্যক / ঐচ্ছিক |
| `string` `integer` `numeric` `boolean` | ধরন |
| `min:3` `max:255` `between:1,10` | সীমা |
| `email` `url` `date` | ফরম্যাট |
| `unique:users,email` | টেবিলে আগে নেই |
| `exists:categories,id` | টেবিলে আছে |
| `confirmed` | `x_confirmation`-এর সাথে মিল |
| `in:a,b,c` | তালিকার একটি |
| `image` `mimes:jpg,png` `max:2048` | ছবি, ধরন, KB |
| `Password::defaults()` | পাসওয়ার্ডের নিয়ম |

## অথ ও অনুমতি

| কোড | কাজ |
|---|---|
| `Auth::attempt($cred, $remember)` | লগইন চেষ্টা |
| `Auth::login($user)` / `Auth::logout()` | লগইন / লগআউট |
| `auth()->user()` / `auth()->id()` | বর্তমান ব্যবহারকারী |
| `Gate::authorize('update', $post)` | না হলে 403 |
| `$user->can('update', $post)` | হ্যাঁ/না |
| `$user->createToken('app')->plainTextToken` | API টোকেন |

## হেল্পার

| কোড | কাজ |
|---|---|
| `dd($x)` / `dump($x)` | দেখাও (ও থামো) |
| `redirect()->route('x')` / `back()` | রিডাইরেক্ট |
| `->with('success', '...')` | ফ্ল্যাশ মেসেজ |
| `session('key')` / `config('app.name')` | সেশন / কনফিগ |
| `now()` / `Str::slug($t)` / `Str::limit($t, 50)` | সময় / স্লাগ / ছোট করা |
| `abort(404)` / `abort_if($cond, 403)` | এরর রেসপন্স |
| `Storage::url($path)` / `asset('x.png')` | ফাইলের URL |
