@props(['title' => null])

<div {{ $attributes->merge(['class' => 'bg-gray-800 text-white px-4 py-2.5 rounded-t']) }}>
    @if($title)
        <span class="text-sm font-semibold">{{ $title }}</span>
    @endif
    {{ $slot }}
</div>
