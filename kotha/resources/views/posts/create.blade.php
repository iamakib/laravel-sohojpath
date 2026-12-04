<x-layout title="নতুন পোস্ট">
    <h1 class="text-2xl font-bold mb-6">নতুন পোস্ট লিখুন</h1>

    <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
        @csrf
        @include('posts._fields')
        <button class="bg-red-600 text-white px-4 py-2 rounded mt-4">প্রকাশ করুন</button>
    </form>
</x-layout>
