<x-layouts.public title="Pengumuman">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-8 px-4 py-10 sm:px-6">
        <x-page-title
            title="Pengumuman"
            description="Pengumuman resmi kampus mengenai jadwal praktik, kuota lahan, dan kegiatan akademik."
            :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Pengumuman']]"
        />

        @if ($announcements->isNotEmpty())
            <div class="divide-y divide-brand/15 rounded-lg border border-brand/15 bg-white">
                @foreach ($announcements as $announcement)
                    <x-announcement-item :announcement="$announcement" :excerpt="true" />
                @endforeach
            </div>

            {{ $announcements->links() }}
        @else
            <x-empty-state title="Belum ada pengumuman" description="Pengumuman yang sudah terbit akan tampil di halaman ini." />
        @endif
    </div>
</x-layouts.public>
