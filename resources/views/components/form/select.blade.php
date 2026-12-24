@props([
    'name',
    'label',
    'options' => [],
    'value' => null,
    'placeholder' => 'Pilih salah satu',
    'required' => false,
])

<div class="space-y-1">
    <label for="{{ $name }}" class="block text-sm font-semibold text-ink">
        {{ $label }} @if ($required)<span class="text-accent" aria-hidden="true">*</span>@endif
    </label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'w-full rounded-lg border border-brand/25 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20']) }}
    >
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $key => $option)
            <option value="{{ $key }}" @selected(old($name, $value) == $key)>{{ $option }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="text-sm font-medium text-accent" role="alert">{{ $message }}</p>
    @enderror
</div>
