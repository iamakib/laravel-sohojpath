<x-layout title="স্বাগতম">
    <section class="text-center py-10">
        <h1 class="text-4xl font-bold text-red-600">কথা</h1>
        <p class="mt-3 text-lg">বাংলায় লেখালেখির একটি প্ল্যাটফর্ম — বই "লারাভেল সহজপাঠ"-এর উদাহরণ প্রজেক্ট।</p>
        <a href="{{ route('posts.index') }}"
           class="inline-block mt-6 bg-red-600 text-white px-5 py-2 rounded">সব পোস্ট পড়ুন</a>
    </section>

    <h2 class="text-xl font-bold mb-4">সর্বশেষ লেখা</h2>

    @forelse ($latest as $post)
        <article class="bg-white rounded shadow-sm p-4 mb-3">
            <a href="{{ route('posts.show', $post) }}" class="font-semibold hover:text-red-600">
                {{ $post->title }}
            </a>
            <p class="text-sm text-gray-500">{{ $post->published_at->diffForHumans() }}</p>
        </article>
    @empty
        <p class="text-gray-500">এখনো কোনো লেখা নেই। <code>php artisan migrate:fresh --seed</code> চালিয়ে দেখুন।</p>
    @endforelse
</x-layout>
