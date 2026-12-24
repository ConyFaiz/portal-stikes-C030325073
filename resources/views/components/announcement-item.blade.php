@props(['announcement', 'excerpt' => false])

<article {{ $attributes->merge(['class' => 'flex flex-col gap-1.5 px-4 py-4']) }}>
    <time datetime="{{ $announcement->published_at->toDateString() }}" class="text-xs font-semibold text-brand tabular-nums">
        {{ $announcement->published_at->translatedFormat('d F Y') }}
    </time>
    <h3 class="font-serif text-base font-semibold text-ink">
        <a href="{{ route('announcements.show', $announcement->slug) }}" class="hover:text-brand focus:outline-none focus:ring-2 focus:ring-brand/40">
            {{ $announcement->title }}
        </a>
    </h3>
    @if ($excerpt)
        <p class="text-sm text-muted">{{ \Illuminate\Support\Str::limit($announcement->body, 150) }}</p>
    @endif
</article>
