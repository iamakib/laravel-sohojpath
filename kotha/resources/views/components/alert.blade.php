@props(['type' => 'success'])

<div {{ $attributes->merge([
    'class' => 'rounded p-3 mb-4 ' . ($type === 'success'
        ? 'bg-green-100 text-green-800'
        : 'bg-red-100 text-red-800'),
]) }}>
    {{ $slot }}
</div>
