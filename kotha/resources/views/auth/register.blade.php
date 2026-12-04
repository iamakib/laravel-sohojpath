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
