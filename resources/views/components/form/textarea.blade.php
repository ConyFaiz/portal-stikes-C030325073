@props([
    'name',
    'label',
    'value' => null,
    'rows' => 4,
    'required' => false,
    'hint' => null,
])

<div class="space-y-1">
    <label for="{{ $name }}" class="block text-sm font-semibold text-ink">
        {{ $label }} @if ($required)<span class="text-accent" aria-hidden="true">*</span>@endif
    </label>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'w-full rounded-lg border border-brand/25 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20']) }}
    >{{ old($name, $value) }}</textarea>
    @if ($hint)
        <p class="text-xs text-muted">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="text-sm font-medium text-accent" role="alert">{{ $message }}</p>
    @enderror
</div>
