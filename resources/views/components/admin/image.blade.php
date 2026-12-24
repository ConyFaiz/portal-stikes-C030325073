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
    <span class="text-xs text-muted">Belum ada gambar</span>
@endif
