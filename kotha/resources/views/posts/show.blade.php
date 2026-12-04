<x-layout :title="$post->title">
    <a href="{{ route('posts.index') }}" class="text-sm text-red-600">← সব পোস্ট</a>

    @if ($post->cover)
        <img src="{{ Storage::url($post->cover) }}" alt="{{ $post->title }}"
             class="w-full h-64 object-cover rounded my-4">
    @endif

    <h1 class="text-3xl font-bold mt-2">{{ $post->title }}</h1>
    <p class="text-sm text-gray-500 mb-4">
        লেখক: {{ $post->user->name }}
        · {{ $post->category?->name ?? 'অশ্রেণীভুক্ত' }}
        · {{ $post->views }} বার পড়া হয়েছে
    </p>

    <div class="leading-relaxed whitespace-pre-line">{{ $post->body }}</div>

    <div class="flex gap-3 my-4">
        @can('update', $post)
            <a href="{{ route('posts.edit', $post) }}"
               class="border px-3 py-1 rounded">সম্পাদনা</a>
        @endcan

        @can('delete', $post)
            <form method="POST" action="{{ route('posts.destroy', $post) }}"
                  onsubmit="return confirm('সত্যিই মুছে ফেলবেন?')">
                @csrf
                @method('DELETE')
                <button class="text-red-600 border px-3 py-1 rounded">মুছুন</button>
            </form>
        @endcan
    </div>

    <h2 class="text-xl font-bold mt-8 mb-3">
        মন্তব্য ({{ $post->comments->count() }})
    </h2>

    @auth
        <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-6">
            @csrf
            <textarea name="body" rows="3" class="w-full border rounded p-2"
                      placeholder="আপনার মতামত লিখুন...">{{ old('body') }}</textarea>
            @error('body') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            <button class="bg-red-600 text-white px-3 py-1 rounded mt-2">মন্তব্য করুন</button>
        </form>
    @else
        <p class="mb-6"><a href="{{ route('login') }}" class="underline">লগইন করে</a> মন্তব্য করুন।</p>
    @endauth

    @forelse ($post->comments as $comment)
        <div class="border-l-4 border-red-200 pl-3 mb-3">
            <p>{{ $comment->body }}</p>
            <p class="text-xs text-gray-500">
                — {{ $comment->user->name }}, {{ $comment->created_at->diffForHumans() }}
            </p>
        </div>
    @empty
        <p class="text-gray-500">এখনো কোনো মন্তব্য নেই।</p>
    @endforelse
</x-layout>
