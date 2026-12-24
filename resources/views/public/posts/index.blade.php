<x-layouts.public title="Berita">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-8 px-4 py-10 sm:px-6">
        <x-page-title
            title="Berita Kampus"
            description="Kabar terbaru dari STIKES Bina Meratus, kegiatan praktik klinik, dan pembaruan mitra."
            :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Berita']]"
        />

        @if ($posts->isNotEmpty())
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" class="h-full" />
                @endforeach
            </div>

            {{ $posts->links() }}
        @else
            <x-empty-state title="Belum ada berita" description="Berita yang sudah terbit akan tampil di halaman ini." />
        @endif
    </div>
</x-layouts.public>
