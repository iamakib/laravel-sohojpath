<x-layout title="সম্পাদনা">
    <h1 class="text-2xl font-bold mb-6">পোস্ট সম্পাদনা</h1>

    <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('posts._fields')
        <button class="bg-red-600 text-white px-4 py-2 rounded mt-4">সংরক্ষণ করুন</button>
    </form>
</x-layout>
