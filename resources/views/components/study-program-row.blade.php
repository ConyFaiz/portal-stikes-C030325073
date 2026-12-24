@props(['program'])

<div class="grid grid-cols-1 gap-3 px-4 py-4 hover:bg-surface transition-colors md:grid-cols-12 md:items-center md:gap-4">
    <div class="md:col-span-2">
        <span class="text-xs font-semibold uppercase tracking-wide text-brand">{{ $program->degree }}</span>
    </div>
    <div class="md:col-span-4">
        <h3 class="font-serif text-lg font-semibold text-ink">
            <a href="{{ route('study-programs.show', $program->slug) }}" class="hover:text-brand focus:outline-none focus:ring-2 focus:ring-brand/40">
                {{ $program->name }}
            </a>
        </h3>
    </div>
    <div class="md:col-span-3">
        <span class="text-sm text-muted tabular-nums">{{ $program->practice_sites_count }} lahan praktik</span>
    </div>
    <div class="md:col-span-3 md:text-right">
        <a
            href="{{ route('practice-sites.index', ['prodi' => $program->slug]) }}"
            class="inline-flex min-h-11 items-center gap-1 text-sm font-semibold text-brand underline underline-offset-4 hover:text-accent focus:outline-none focus:ring-2 focus:ring-brand/40"
        >
            Lihat lahan <span aria-hidden="true" class="ml-1">→</span>
        </a>
    </div>
</div>
