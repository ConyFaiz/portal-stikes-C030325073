@props(['code', 'title', 'message'])

<x-layouts.public :title="$title">
    <div class="mx-auto flex min-h-[60vh] max-w-[1200px] flex-col items-start justify-center gap-4 px-4 py-16 sm:px-6">
        <p class="text-sm font-semibold text-accent">Kode {{ $code }}</p>
        <h1 class="font-serif text-3xl font-semibold text-brand sm:text-4xl">{{ $title }}</h1>
        <p class="max-w-xl text-base text-muted">{{ $message }}</p>

        <div class="flex flex-wrap gap-3">
            {{ $slot }}
            <a href="/" class="inline-flex min-h-11 items-center rounded-lg border border-brand/25 bg-white px-5 text-sm font-semibold text-brand hover:bg-brand-soft focus:outline-none focus:ring-2 focus:ring-brand/40">Ke beranda</a>
        </div>
    </div>
</x-layouts.public>
