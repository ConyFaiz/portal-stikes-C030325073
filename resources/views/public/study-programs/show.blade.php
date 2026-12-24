<x-layouts.public :title="$program->name">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-8 px-4 py-10 sm:px-6">
        <x-page-title
            :title="$program->name"
            :description="$program->degree"
            :breadcrumb="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Program Studi', 'url' => route('study-programs.index')],
                ['label' => $program->name],
            ]"
        />

        <section class="flex flex-col gap-3 rounded-lg border border-brand/15 bg-white p-6">
            <h2 class="font-serif text-2xl font-semibold text-brand">Gambaran Program Studi</h2>
            <p class="max-w-3xl whitespace-pre-line text-base text-ink">{{ $program->description }}</p>
        </section>

        <section class="flex flex-col gap-5">
            <div class="flex flex-wrap items-baseline justify-between gap-3">
                <div class="flex flex-col gap-1">
                    <h2 class="font-serif text-2xl font-semibold text-brand">Tempat praktik mahasiswa</h2>
                    <p class="text-sm text-muted">Daftar lahan praktik aktif untuk rotasi klinik mahasiswa {{ $program->name }}.</p>
                </div>
                <a href="{{ route('practice-sites.index', ['prodi' => $program->slug]) }}" class="text-sm font-semibold text-brand underline underline-offset-4 hover:text-accent">
                    Lihat semua lahan praktik
                </a>
            </div>

            @if ($sites->isNotEmpty())
                <div class="divide-y divide-brand/15 rounded-lg border border-brand/15 bg-white">
                    @foreach ($sites as $site)
                        <div class="grid grid-cols-1 gap-3 px-4 py-4 hover:bg-surface md:grid-cols-12 md:items-center md:gap-4">
                            <div class="md:col-span-4">
                                <h3 class="font-serif text-base font-semibold text-ink">
                                    <a href="{{ route('practice-sites.show', $site->slug) }}" class="hover:text-brand focus:outline-none focus:ring-2 focus:ring-brand/40">
                                        {{ $site->name }}
                                    </a>
                                </h3>
                            </div>
                            <div class="md:col-span-2">
                                <span class="text-xs font-semibold uppercase tracking-wide text-brand">
                                    {{ \App\Models\PracticeSite::TYPES[$site->type] ?? $site->type }}
                                </span>
                            </div>
                            <div class="md:col-span-2 text-sm text-muted">{{ $site->city }}</div>
                            <div class="md:col-span-2">
                                <x-quota-badge :quota="$site->pivot->quota.' mahasiswa'" />
                            </div>
                            <div class="md:col-span-2 md:text-right">
                                <a href="{{ route('practice-sites.show', $site->slug) }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-brand underline underline-offset-4 hover:text-accent">
                                    Lihat detail <span aria-hidden="true" class="ml-1">→</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Belum ada lahan praktik" description="Belum ada lahan praktik aktif untuk program studi ini." />
            @endif
        </section>

        <section class="flex flex-col gap-5">
            <h2 class="font-serif text-2xl font-semibold text-brand">Program studi lain</h2>
            <div class="divide-y divide-brand/15 rounded-lg border border-brand/15 bg-white">
                @forelse ($others as $other)
                    <x-study-program-row :program="$other" />
                @empty
                    <p class="px-4 py-6 text-sm text-muted">Belum ada program studi lain.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.public>
