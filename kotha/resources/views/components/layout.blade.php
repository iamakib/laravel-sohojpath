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
        <div class="max-w-4xl mx-auto px-4 py-3 flex items-center gap-6">
            <a href="{{ route('home') }}" class="font-bold text-red-600">কথা</a>
            <a href="{{ route('posts.index') }}">পোস্ট</a>
            <a href="{{ route('about') }}">আমাদের সম্পর্কে</a>

            <div class="ml-auto flex items-center gap-4">
                @auth
                    <span class="text-sm text-gray-500">{{ auth()->user()->name }}</span>
                    <a href="{{ route('posts.create') }}" class="text-red-600">লিখুন</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button>লগআউট</button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}">লগইন</a>
                    <a href="{{ route('register') }}">রেজিস্টার</a>
                @endguest
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 py-8">
        @if (session('success'))
            <x-alert>{{ session('success') }}</x-alert>
        @endif

        {{ $slot }}
    </main>

    @include('partials.footer')
</body>
</html>
