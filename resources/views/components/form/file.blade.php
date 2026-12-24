@props([
    'name',
    'label',
    'required' => false,
    'accept' => 'image/jpeg,image/png,image/webp',
])

<div class="space-y-1">
    <label for="{{ $name }}" class="block text-sm font-semibold text-ink">
        {{ $label }} @if ($required)<span class="text-accent" aria-hidden="true">*</span>@endif
    </label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="file"
        accept="{{ $accept }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'block w-full rounded-lg border border-brand/25 bg-white px-3 py-2 text-sm text-ink file:mr-3 file:rounded file:border-0 file:bg-brand-soft file:px-3 file:py-1 file:text-sm file:font-semibold file:text-brand focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20']) }}
    >
    <p class="text-xs text-muted">JPG, PNG, atau WebP, maksimal 2 MB.</p>
    @error($name)
        <p class="text-sm font-medium text-accent" role="alert">{{ $message }}</p>
    @enderror
</div>
