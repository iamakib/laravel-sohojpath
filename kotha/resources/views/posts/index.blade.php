<x-layout title="সব পোস্ট">
    <h1 class="text-3xl font-bold mb-6">সব পোস্ট</h1>

    @foreach ($posts as $post)
        <article class="bg-white rounded shadow-sm p-5 mb-4">
            <h2 class="text-xl font-semibold">
                <a href="{{ route('posts.show', $post) }}" class="hover:text-red-600">{{ $post->title }}</a>
            </h2>
            <p class="text-sm text-gray-500">
                {{ $post->user->name }} · {{ $post->category?->name ?? 'অশ্রেণীভুক্ত' }}
                · {{ $post->comments_count }} মন্তব্য
            </p>
            <p class="mt-2">{{ Str::limit($post->body, 120) }}</p>
        </article>
    @endforeach

    {{ $posts->links() }}
</x-layout>
