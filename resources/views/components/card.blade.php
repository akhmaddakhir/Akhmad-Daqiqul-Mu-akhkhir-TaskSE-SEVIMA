@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'bg-white border border-gray-200 rounded ' . $class]) }}>
    {{ $slot }}
</div>
