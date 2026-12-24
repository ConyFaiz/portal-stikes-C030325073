@props(['post', 'featured' => false])

<article {{ $attributes->merge(['class' => 'flex flex-col overflow-hidden rounded-lg border border-brand/15 bg-white']) }}>
    <x-admin.image
        :path="$post->cover_path"
        :alt="'Foto berita: '.$post->title"
        :class="($featured ? 'h-60' : 'h-44').' w-full object-cover'"
    />

    <div class="flex flex-1 flex-col gap-2 p-4">
        <time datetime="{{ $post->published_at->toDateString() }}" class="text-xs font-semibold text-muted tabular-nums">
            {{ $post->published_at->translatedFormat('d F Y') }}
        </time>
        <h3 class="font-serif text-lg font-semibold text-ink">
            <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-brand focus:outline-none focus:ring-2 focus:ring-brand/40">
                {{ $post->title }}
            </a>
        </h3>
        @if ($post->excerpt)
            <p class="text-sm text-muted">{{ $post->excerpt }}</p>
        @endif
        <a
            href="{{ route('posts.show', $post->slug) }}"
            class="mt-auto inline-flex min-h-11 items-center pt-2 text-sm font-semibold text-brand underline underline-offset-4 hover:text-accent focus:outline-none focus:ring-2 focus:ring-brand/40"
        >
            Baca selengkapnya <span aria-hidden="true" class="ml-1">→</span>
        </a>
    </div>
</article>
