@props(['label', 'count'])

<div {{ $attributes->merge(['class' => 'px-4 py-3']) }}>
    <p class="text-xs text-gray-500">{{ $label }}</p>
    <p class="mt-1 text-lg font-semibold">{{ $count }}</p>
</div>
