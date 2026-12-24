@props([
    'title' => 'Belum ada data yang cocok',
    'description' => null,
    'actionLabel' => null,
    'actionUrl' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-lg border border-brand/15 bg-white px-6 py-10 text-center']) }}>
    <h2 class="font-serif text-xl font-semibold text-ink">{{ $title }}</h2>

    @if ($description)
        <p class="mx-auto mt-2 max-w-md text-sm text-muted">{{ $description }}</p>
    @endif

    {{ $slot }}

    @if ($actionLabel && $actionUrl)
        <a
            href="{{ $actionUrl }}"
            class="mt-5 inline-flex min-h-11 items-center justify-center rounded-lg bg-accent px-5 py-2.5 text-sm font-semibold text-white hover:brightness-95 focus:outline-none focus:ring-2 focus:ring-brand/40"
        >
            {{ $actionLabel }}
        </a>
    @endif
</div>
