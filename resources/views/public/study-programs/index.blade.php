<x-layouts.public title="Program Studi">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-8 px-4 py-10 sm:px-6">
        <x-page-title
            title="Program Studi"
            description="Pilih program studi untuk melihat deskripsi dan daftar lahan praktik yang menerima mahasiswa."
            :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Program Studi']]"
        />

        <div class="divide-y divide-brand/15 rounded-lg border border-brand/15 bg-white">
            @forelse ($programs as $program)
                <x-study-program-row :program="$program" />
            @empty
                <x-empty-state title="Belum ada program studi" description="Data program studi belum tersedia." />
            @endforelse
        </div>
    </div>
</x-layouts.public>
