{{-- অধ্যায় ১৬-এর অনুশীলনী: লগইন ফর্ম --}}
<x-layout title="লগইন">
    <h1 class="text-2xl font-bold mb-6">লগইন</h1>

    <form method="POST" action="/login" class="max-w-md space-y-4">
        @csrf
        <input name="email" type="email" value="{{ old('email') }}" placeholder="ইমেইল"
               class="w-full border rounded p-2">
        <input name="password" type="password" placeholder="পাসওয়ার্ড"
               class="w-full border rounded p-2">

        <label class="flex items-center gap-2">
            <input type="checkbox" name="remember"> আমাকে মনে রাখুন
        </label>

        @if ($errors->any())
            <x-alert type="error">{{ $errors->first() }}</x-alert>
        @endif

        <button class="bg-red-600 text-white px-4 py-2 rounded">লগইন করুন</button>
    </form>

    <p class="mt-4 text-sm">অ্যাকাউন্ট নেই? <a href="{{ route('register') }}" class="underline">রেজিস্টার করুন</a></p>
</x-layout>
