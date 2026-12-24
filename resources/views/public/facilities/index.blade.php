<x-layouts.public title="Fasilitas">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-8 px-4 py-10 sm:px-6">
        <x-page-title
            title="Fasilitas Kampus"
            description="Sarana dan prasarana yang mendukung pembelajaran dan praktikum mahasiswa sebelum terjun ke lahan praktik klinik."
            :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Fasilitas']]"
        />

        @if ($facilities->isNotEmpty())
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    <x-facility-card :facility="$facility" class="h-full" />
                @endforeach
            </div>
        @else
            <x-empty-state title="Belum ada fasilitas" description="Data fasilitas kampus belum tersedia." />
        @endif
    </div>
</x-layouts.public>
