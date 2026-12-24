<x-layouts.public title="Beranda">
    <section class="bg-brand text-white">
        <div class="mx-auto grid max-w-[1200px] grid-cols-1 items-center gap-8 px-4 py-12 sm:px-6 lg:grid-cols-12">
            <div class="flex flex-col gap-6 lg:col-span-7">
                <div class="flex flex-col gap-4">
                    <h1 class="font-serif text-3xl font-semibold text-balance sm:text-5xl">
                        {{ $profile?->hero_title ?? 'Belajar di kampus, terampil di lahan praktik' }}
                    </h1>
                    <p class="max-w-2xl text-base text-brand-soft sm:text-lg">
                        {{ $profile?->hero_text ?? 'Telusuri lahan praktik, kuota tiap prodi, dan kontak mitra dalam satu tempat.' }}
                    </p>
                </div>

                <form method="get" action="{{ route('practice-sites.index') }}" class="flex flex-col gap-4 rounded-lg border border-brand/15 bg-white p-5 text-ink">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
                        <div class="md:col-span-5">
                            <x-form.select
                                name="prodi"
                                label="Program studi"
                                placeholder="Semua program studi"
                                :options="$programs->pluck('name', 'slug')->all()"
                            />
                        </div>
                        <div class="md:col-span-4">
                            <x-form.select
                                name="jenis"
                                label="Jenis lahan"
                                placeholder="Semua jenis lahan"
                                :options="\App\Models\PracticeSite::TYPES"
                            />
                        </div>
                        <div class="md:col-span-3">
                            <x-form.button class="min-h-11 w-full">Cari lahan praktik</x-form.button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-5">
                <x-admin.image
                    :path="$posts->first()?->cover_path"
                    :alt="'Kegiatan kampus STIKES Bina Meratus: '.($posts->first()?->title ?? 'laboratorium keterampilan klinik')"
                    class="h-72 w-full rounded-lg border border-white/20 object-cover sm:h-96"
                />
            </div>
        </div>
    </section>

    <section class="border-b border-brand/15 bg-white">
        <div class="mx-auto grid max-w-[1200px] grid-cols-1 items-center gap-8 px-4 py-12 sm:px-6 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-admin.image
                    :path="$profile?->head_photo_path"
                    :alt="$profile?->head_name ? 'Potret '.$profile->head_name : 'Potret Ketua STIKES Bina Meratus'"
                    class="h-80 w-full rounded-lg border border-brand/15 object-cover object-top"
                />
            </div>
            <div class="flex flex-col gap-4 lg:col-span-8">
                <h2 class="font-serif text-2xl font-semibold text-brand">Sambutan Ketua</h2>
                <p class="max-w-3xl whitespace-pre-line text-base text-ink">
                    {{ $profile?->welcome ?? 'Selamat datang di STIKES Bina Meratus.' }}
                </p>
                <div class="flex flex-col gap-1 border-t border-brand/15 pt-4">
                    <p class="font-semibold text-ink">{{ $profile?->head_name ?? 'Ketua STIKES Bina Meratus' }}</p>
                    <p class="text-sm text-muted">Ketua STIKES Bina Meratus</p>
                </div>
            </div>
        </div>
    </section>

    <section id="program-studi" class="border-b border-brand/15 bg-surface">
        <div class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6">
            <div class="mb-6 flex flex-col gap-2">
                <h2 class="font-serif text-2xl font-semibold text-brand">Program Studi</h2>
                <p class="max-w-2xl text-sm text-muted">Program studi kesehatan beserta jumlah lahan praktik aktif di Kalimantan Selatan.</p>
            </div>
            <div class="divide-y divide-brand/15 rounded-lg border-y border-brand/15 bg-white">
                @forelse ($programs as $program)
                    <x-study-program-row :program="$program" />
                @empty
                    <p class="px-4 py-6 text-sm text-muted">Belum ada program studi.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="border-b border-brand/15 bg-white">
        <div class="mx-auto grid max-w-[1200px] grid-cols-1 gap-10 px-4 py-12 sm:px-6 lg:grid-cols-12">
            <div class="flex flex-col gap-5 lg:col-span-7">
                <div class="flex items-baseline justify-between border-b border-brand/15 pb-3">
                    <h2 class="font-serif text-2xl font-semibold text-brand">Berita Kampus</h2>
                    <a href="{{ route('posts.index') }}" class="text-sm font-semibold text-brand underline underline-offset-4 hover:text-accent">Arsip berita</a>
                </div>

                @if ($posts->isNotEmpty())
                    <x-post-card :post="$posts->first()" :featured="true" />
                @endif

                @if ($posts->count() > 1)
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        @foreach ($posts->skip(1) as $post)
                            <x-post-card :post="$post" />
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="flex flex-col gap-5 lg:col-span-5">
                <div class="flex items-baseline justify-between border-b border-brand/15 pb-3">
                    <h2 class="font-serif text-2xl font-semibold text-brand">Pengumuman</h2>
                    <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-brand underline underline-offset-4 hover:text-accent">Semua pengumuman</a>
                </div>

                <div class="divide-y divide-brand/15 rounded-lg border border-brand/15 bg-surface">
                    @forelse ($announcements as $announcement)
                        <x-announcement-item :announcement="$announcement" :excerpt="true" />
                    @empty
                        <p class="px-4 py-6 text-sm text-muted">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6">
            <div class="mb-6 flex flex-wrap items-baseline justify-between gap-3">
                <div class="flex flex-col gap-2">
                    <h2 class="font-serif text-2xl font-semibold text-brand">Fasilitas Kampus</h2>
                    <p class="text-sm text-muted">Sarana praktikum sebelum mahasiswa diterjunkan ke lahan praktik klinik.</p>
                </div>
                <a href="{{ route('facilities.index') }}" class="text-sm font-semibold text-brand underline underline-offset-4 hover:text-accent">Semua fasilitas</a>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                @forelse ($facilities as $facility)
                    <x-facility-card :facility="$facility" />
                @empty
                    <p class="text-sm text-muted">Belum ada fasilitas.</p>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.public>
