<x-layouts.public title="Profil">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-8 px-4 py-10 sm:px-6">
        <x-page-title
            title="Profil Kampus"
            description="Mengenal STIKES Bina Meratus, sambutan ketua, visi, dan misi."
            :breadcrumb="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Profil']]"
        />

        <section class="grid grid-cols-1 items-center gap-8 rounded-lg border border-brand/15 bg-white p-6 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <x-admin.image
                    :path="$profile?->head_photo_path"
                    :alt="$profile?->head_name ? 'Potret '.$profile->head_name : 'Potret Ketua STIKES Bina Meratus'"
                    class="h-80 w-full rounded-lg border border-brand/15 object-cover object-top"
                />
            </div>
            <div class="flex flex-col gap-4 lg:col-span-8">
                <h2 class="font-serif text-2xl font-semibold text-brand">Sambutan Ketua</h2>
                <p class="whitespace-pre-line text-base text-ink">
                    {{ $profile?->welcome ?? 'Selamat datang di STIKES Bina Meratus.' }}
                </p>
                <div class="border-t border-brand/15 pt-4">
                    <p class="font-semibold text-ink">{{ $profile?->head_name ?? 'Ketua STIKES Bina Meratus' }}</p>
                    <p class="text-sm text-muted">Ketua STIKES Bina Meratus</p>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <section class="flex flex-col gap-3 rounded-lg border border-brand/15 bg-white p-6">
                <h2 class="font-serif text-2xl font-semibold text-brand">Visi</h2>
                <p class="whitespace-pre-line text-base text-ink">
                    {{ $profile?->vision ?? 'Belum ada visi yang ditampilkan.' }}
                </p>
            </section>

            <section class="flex flex-col gap-3 rounded-lg border border-brand/15 bg-white p-6">
                <h2 class="font-serif text-2xl font-semibold text-brand">Misi</h2>
                <p class="whitespace-pre-line text-base text-ink">
                    {{ $profile?->mission ?? 'Belum ada misi yang ditampilkan.' }}
                </p>
            </section>
        </div>
    </div>
</x-layouts.public>
