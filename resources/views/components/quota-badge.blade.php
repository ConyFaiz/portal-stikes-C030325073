@props([
    'quota' => null,
    'label' => null,
])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-lg bg-quota px-2.5 py-1 text-sm font-semibold text-ink']) }}>
    @if ($label)
        <span>{{ $label }}</span>
        @if ($quota !== null)
            <span aria-hidden="true">·</span>
        @endif
    @endif
    @if ($quota !== null)
        <span class="tabular-nums">{{ $quota }}</span>
    @endif
</span>
