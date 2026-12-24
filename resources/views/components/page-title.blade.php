@props([
    'title',
    'description' => null,
    'breadcrumb' => [],
])

<div class="space-y-3">
    @if ($breadcrumb)
        <nav aria-label="Jejak halaman">
            <ol class="flex flex-wrap items-center gap-2 text-sm text-muted">
                @foreach ($breadcrumb as $item)
                    <li class="flex items-center gap-2">
                        @if ($loop->last)
                            <span aria-current="page" class="font-semibold text-ink">{{ $item['label'] }}</span>
                        @else
                            <a href="{{ $item['url'] ?? '#' }}" class="underline underline-offset-4 hover:text-brand focus:outline-none focus:ring-2 focus:ring-brand/40">{{ $item['label'] }}</a>
                            <span aria-hidden="true">/</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </nav>
    @endif

    <h1 class="font-serif text-3xl font-semibold text-brand sm:text-4xl">{{ $title }}</h1>

    @if ($description)
        <p class="max-w-3xl text-base text-muted">{{ $description }}</p>
    @endif
</div>
