<x-layouts.public :title="$post->title">
    <article class="mx-auto flex max-w-[1200px] flex-col gap-8 px-4 py-10 sm:px-6">
        <x-page-title
            :title="$post->title"
            :breadcrumb="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Berita', 'url' => route('posts.index')],
                ['label' => $post->title],
            ]"
        />

        <div class="flex flex-wrap items-center gap-3 text-sm text-muted">
            <time datetime="{{ $post->published_at->toDateString() }}" class="tabular-nums">
                {{ $post->published_at->translatedFormat('d F Y') }}
            </time>
            @if ($post->user)
                <span aria-hidden="true">·</span>
                <span>Oleh {{ $post->user->name }}</span>
            @endif
        </div>

        <x-admin.image
            :path="$post->cover_path"
            :alt="'Foto berita: '.$post->title"
            class="max-h-96 w-full rounded-lg border border-brand/15 object-cover"
        />

        @if ($post->excerpt)
            <p class="max-w-3xl text-lg font-medium text-ink">{{ $post->excerpt }}</p>
        @endif

        <p class="max-w-3xl whitespace-pre-line text-base leading-relaxed text-ink">{{ $post->body }}</p>

        <a href="{{ route('posts.index') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-brand underline underline-offset-4 hover:text-accent">
            ← Kembali ke daftar berita
        </a>
    </article>
</x-layouts.public>
