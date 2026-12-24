@props([
    'as' => 'button',
    'type' => 'submit',
    'href' => null,
    'variant' => 'primary',
])

@php
    $style = match ($variant) {
        'secondary' => 'border border-brand/40 bg-white text-brand hover:bg-brand-soft',
        'danger' => 'border border-red-700 bg-white text-red-700 hover:bg-red-50',
        default => 'border border-accent bg-accent text-white hover:brightness-95',
    };
    $classes = "inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-brand/40 {$style}";
@endphp

@if ($as === 'a')
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
