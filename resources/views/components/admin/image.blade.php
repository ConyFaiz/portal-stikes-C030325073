@props([
    'path' => null,
    'alt' => '',
    'class' => 'h-16 w-24 rounded-lg border border-brand/15 object-cover',
])

@if ($path)
    <img
        src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.media'))->url($path) }}"
        alt="{{ $alt }}"
        class="{{ $class }}"
    >
@else
    <div {{ $attributes->merge(['class' => $class.' flex items-center justify-center bg-brand-soft px-2 text-center text-xs font-semibold text-brand']) }}>
        Belum ada gambar
    </div>
@endif
