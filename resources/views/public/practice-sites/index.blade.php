<x-layouts.public title="Lahan Praktik Klinik">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-8 px-4 py-10 sm:px-6">
        <x-page-title
            title="Lahan Praktik Klinik"
            description="Daftar rumah sakit, puskesmas, klinik, apotek, dan laboratorium mitra beserta kuota penempatan mahasiswa untuk semester berjalan."
            :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Lahan Praktik']]"
        />

        <form method="get" action="{{ route('practice-sites.index') }}" class="rounded-lg border border-brand/15 bg-white p-5">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
                <div class="md:col-span-3">
                    <x-form.input
                        name="q"
                        label="Kata kunci"
                        placeholder="Cari nama atau kota"
                        :value="$filters['q']"
                    />
                </div>
                <div class="md:col-span-3">
                    <x-form.select
                        name="prodi"
                        label="Program studi"
                        placeholder="Semua program studi"
                        :options="$programs->pluck('name', 'slug')->all()"
                        :value="$filters['prodi']"
                    />
                </div>
                <div class="md:col-span-2">
                    <x-form.select
                        name="jenis"
                        label="Jenis lahan"
                        placeholder="Semua jenis"
                        :options="$types"
                        :value="$filters['jenis']"
                    />
                </div>
                <div class="md:col-span-2">
                    <x-form.select
                        name="kota"
                        label="Kota/kabupaten"
                        placeholder="Semua wilayah"
                        :options="$cities->mapWithKeys(fn ($city) => [$city => $city])->all()"
                        :value="$filters['kota']"
                    />
                </div>
                <div class="flex flex-col items-start gap-2 md:col-span-2">
                    <x-form.button class="min-h-11 w-full">Terapkan</x-form.button>
                    @if ($hasFilters)
                        <a href="{{ route('practice-sites.index') }}" class="text-sm font-semibold text-brand underline underline-offset-4 hover:text-accent">
                            Hapus filter
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <p class="text-sm font-semibold text-ink tabular-nums">{{ $sites->total() }} lahan praktik ditemukan</p>

        @if ($sites->isNotEmpty())
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($sites as $site)
                    <x-practice-card :site="$site" class="h-full" />
                @endforeach
            </div>

            {{ $sites->links() }}
        @else
            <x-empty-state
                title="Belum ada lahan praktik yang cocok"
                description="Coba ubah kata kunci pencarian atau pilih kombinasi program studi, jenis, dan wilayah yang berbeda."
                :actionLabel="$hasFilters ? 'Hapus filter' : null"
                :actionUrl="route('practice-sites.index')"
            />
        @endif
    </div>
</x-layouts.public>
