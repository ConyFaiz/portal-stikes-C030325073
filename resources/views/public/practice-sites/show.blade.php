@php
    $typeLabel = \App\Models\PracticeSite::TYPES[$site->type] ?? $site->type;
@endphp

<x-layouts.public :title="$site->name">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-8 px-4 py-10 sm:px-6">
        <x-page-title
            :title="$site->name"
            :description="$typeLabel.' · '.$site->city"
            :breadcrumb="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Lahan Praktik', 'url' => route('practice-sites.index')],
                ['label' => $site->name],
            ]"
        />

        <x-admin.image
            :path="$site->photo_path"
            :alt="'Foto '.$site->name.' di '.$site->city"
            class="h-60 w-full rounded-lg border border-brand/15 object-cover"
        />

        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
            <div class="flex flex-col gap-8 lg:col-span-8">
                <section class="flex flex-col gap-2">
                    <h2 class="font-serif text-2xl font-semibold text-brand">Deskripsi Layanan</h2>
                    <p class="max-w-3xl whitespace-pre-line text-base text-ink">{{ $site->services }}</p>
                </section>

                <section class="flex flex-col gap-3">
                    <h2 class="font-serif text-2xl font-semibold text-brand">Kuota per program studi</h2>

                    @if ($site->studyPrograms->isNotEmpty())
                        <div class="overflow-hidden rounded-lg border border-brand/15 bg-white">
                            <table class="w-full text-left text-sm">
                                <thead class="border-b border-brand/15 bg-brand-soft text-brand">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 font-semibold">Program studi</th>
                                        <th scope="col" class="px-4 py-3 text-right font-semibold">Kuota mahasiswa</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-brand/15">
                                    @foreach ($site->studyPrograms as $program)
                                        <tr>
                                            <td class="px-4 py-3 font-medium text-ink">
                                                <a href="{{ route('study-programs.show', $program->slug) }}" class="hover:text-brand focus:outline-none focus:ring-2 focus:ring-brand/40">
                                                    {{ $program->name }}
                                                </a>
                                            </td>
                                            <td class="px-4 py-3 text-right">
                                                <x-quota-badge :quota="$program->pivot->quota.' mahasiswa'" />
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <x-empty-state title="Belum ada kuota" description="Lahan ini belum memiliki program studi terdaftar." />
                    @endif
                </section>
            </div>

            <aside class="flex flex-col gap-4 rounded-lg border border-brand/15 bg-white p-6 lg:col-span-4">
                <h2 class="border-b border-brand/15 pb-3 font-serif text-xl font-semibold text-brand">Kontak Lahan</h2>
                <div class="flex flex-col gap-1">
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">Alamat</p>
                    <p class="whitespace-pre-line text-sm text-ink">{{ $site->address }}</p>
                </div>
                <div class="flex flex-col gap-1 border-t border-brand/15 pt-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">Telepon</p>
                    <p class="text-sm text-ink tabular-nums">{{ $site->phone ?: 'Belum ada nomor telepon' }}</p>
                </div>
            </aside>
        </div>

        <section class="flex flex-col gap-5">
            <div class="flex flex-wrap items-baseline justify-between gap-3 border-b border-brand/15 pb-3">
                <h2 class="font-serif text-2xl font-semibold text-brand">Lahan praktik lain</h2>
                <a href="{{ route('practice-sites.index') }}" class="text-sm font-semibold text-brand underline underline-offset-4 hover:text-accent">
                    Lihat semua lahan
                </a>
            </div>

            @if ($others->isNotEmpty())
                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                    @foreach ($others as $other)
                        <x-practice-card :site="$other" class="h-full" />
                    @endforeach
                </div>
            @else
                <p class="text-sm text-muted">Belum ada lahan praktik lain.</p>
            @endif
        </section>
    </div>
</x-layouts.public>
