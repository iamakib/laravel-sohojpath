# অধ্যায় ০৮: Blade টেমপ্লেট

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ০৮-এর সব কোড, বইয়ের ক্রমে।

### ১. টার্মিনাল

```bash
$ php artisan make:view about
   INFO  View [resources/views/about.blade.php] created successfully.
```

### ২. resources/views/about.blade.php

```html
<h1>{{ $title }}</h1>
<p>প্রতিষ্ঠার সাল: {{ $year }}</p>
```

### ৩. app/Http/Controllers/PageController.php

```php
public function about()
{
    return view('about', [
        'title' => 'কথা সম্পর্কে',
        'year'  => 2026,
    ]);
    // বিকল্প: $title = '...'; $year = 2026; return view('about', compact('title', 'year'));
}
```

### ৪.

```html
{{ $name }}                 {{-- এস্কেপ করা — সবসময় এটিই ব্যবহার করুন --}}
{!! $trustedHtml !!}        {{-- এস্কেপ ছাড়া — শুধু নিজের বিশ্বস্ত HTML-এর জন্য --}}
{{ $user->name ?? 'অতিথি' }}  {{-- মান না থাকলে বিকল্প --}}
{{ strtoupper($code) }}     {{-- যেকোনো PHP এক্সপ্রেশন চলে --}}
@{{ vueVariable }}          {{-- @ দিলে Blade এটি ছুঁয়েও দেখবে না --}}
```

### ৫. resources/views/about.blade.php

```html
@if ($year >= 2026)
    <p>আমরা একদম নতুন!</p>
@elseif ($year > 2020)
    <p>আমরা কয়েক বছর ধরে আছি।</p>
@else
    <p>আমরা পুরোনো প্রতিষ্ঠান।</p>
@endif

@isset($tagline)
    <p>{{ $tagline }}</p>
@endisset

<h2>আমাদের দল</h2>
<ul>
    @forelse ($team as $member)
        <li @class(['font-bold' => $loop->first])>
            {{ $loop->iteration }}. {{ $member }}
            @if ($loop->last) (সর্বশেষ যোগদানকারী) @endif
        </li>
    @empty
        <li>এখনো কেউ যোগ দেয়নি।</li>
    @endforelse
</ul>
```

### ৬. resources/views/components/layout.blade.php

```html
@props(['title' => 'কথা'])

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white shadow-sm">
        <div class="max-w-4xl mx-auto px-4 py-3 flex gap-6">
            <a href="{{ route('home') }}" class="font-bold text-red-600">কথা</a>
            <a href="{{ route('about') }}">আমাদের সম্পর্কে</a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    @include('partials.footer')
</body>
</html>
```

### ৭. resources/views/partials/footer.blade.php

```html
<footer class="text-center text-sm text-gray-500 py-6">
    © {{ date('Y') }} কথা — বাংলায় লিখুন, বাংলায় পড়ুন
</footer>
```

### ৮. resources/views/about.blade.php

```html
<x-layout :title="$title">
    <h1 class="text-3xl font-bold mb-4">{{ $title }}</h1>
    <p>প্রতিষ্ঠার সাল: {{ $year }}</p>
    {{-- আগের দল-তালিকার কোড এখানে থাকবে --}}
</x-layout>
```

### ৯. resources/views/components/alert.blade.php

```html
@props(['type' => 'success'])

<div {{ $attributes->merge([
    'class' => 'rounded p-3 mb-4 ' . ($type === 'success'
        ? 'bg-green-100 text-green-800'
        : 'bg-red-100 text-red-800'),
]) }}>
    {{ $slot }}
</div>
```

### ১০.

```html
<x-alert>পোস্টটি সংরক্ষিত হয়েছে!</x-alert>
<x-alert type="error" class="font-bold">কিছু একটা ভুল হয়েছে।</x-alert>
```
