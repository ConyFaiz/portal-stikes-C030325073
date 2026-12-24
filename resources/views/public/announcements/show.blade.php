<x-layouts.public :title="$announcement->title">
    <article class="mx-auto flex max-w-[1200px] flex-col gap-8 px-4 py-10 sm:px-6">
        <x-page-title
            :title="$announcement->title"
            :breadcrumb="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Pengumuman', 'url' => route('announcements.index')],
                ['label' => $announcement->title],
            ]"
        />

        <div class="flex flex-wrap items-center gap-3 text-sm text-muted">
            <time datetime="{{ $announcement->published_at->toDateString() }}" class="tabular-nums">
                {{ $announcement->published_at->translatedFormat('d F Y') }}
            </time>
            @if ($announcement->user)
                <span aria-hidden="true">·</span>
                <span>Oleh {{ $announcement->user->name }}</span>
            @endif
        </div>

        <p class="max-w-3xl whitespace-pre-line text-base leading-relaxed text-ink">{{ $announcement->body }}</p>

        <a href="{{ route('announcements.index') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-brand underline underline-offset-4 hover:text-accent">
            ← Kembali ke daftar pengumuman
        </a>
    </article>
</x-layouts.public>
