<x-layout :title="$title">
    <h1 class="text-3xl font-bold mb-4">{{ $title }}</h1>

    @if ($year >= 2026)
        <p>আমরা একদম নতুন!</p>
    @elseif ($year > 2020)
        <p>আমরা কয়েক বছর ধরে আছি।</p>
    @else
        <p>আমরা পুরোনো প্রতিষ্ঠান।</p>
    @endif

    <p>প্রতিষ্ঠার সাল: {{ $year }}</p>

    @isset($tagline)
        <p>{{ $tagline }}</p>
    @endisset

    <h2 class="text-xl font-bold mt-6 mb-2">আমাদের দল</h2>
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
</x-layout>
