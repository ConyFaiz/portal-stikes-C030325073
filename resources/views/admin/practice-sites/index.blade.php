<x-layouts.admin title="Lahan Praktik">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-admin.search-form :action="route('admin.practice-sites.index')" :search="$search" placeholder="Cari nama lahan" />
        <x-form.button as="a" :href="route('admin.practice-sites.create')">Tambah lahan</x-form.button>
    </div>

    <div class="mt-5 hidden overflow-hidden rounded-lg border border-brand/15 bg-white md:block">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-brand/15 bg-brand-soft text-brand">
                <tr>
                    <th class="px-4 py-3 font-semibold">Nama</th>
                    <th class="px-4 py-3 font-semibold">Jenis</th>
                    <th class="px-4 py-3 font-semibold">Kota / kabupaten</th>
                    <th class="px-4 py-3 font-semibold">Prodi dan kuota</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand/10">
                @forelse ($sites as $site)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $site->name }}</td>
                        <td class="px-4 py-3 text-muted">{{ \App\Models\PracticeSite::TYPES[$site->type] ?? $site->type }}</td>
                        <td class="px-4 py-3 text-muted">{{ $site->city }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @foreach ($site->studyPrograms as $program)
                                    <span class="inline-flex items-center gap-1 rounded bg-brand-soft px-2 py-0.5 text-xs text-brand">
                                        {{ $program->name }}
                                        <span class="rounded bg-quota px-1.5 font-semibold text-ink">{{ $program->pivot->quota }}</span>
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="{{ $site->is_active ? 'font-semibold text-brand' : 'text-muted' }}">{{ $site->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <x-admin.row-actions :edit="route('admin.practice-sites.edit', $site)" :delete="route('admin.practice-sites.destroy', $site)" :name="$site->name" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-muted">Belum ada lahan praktik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5 space-y-3 md:hidden">
        @forelse ($sites as $site)
            <div class="rounded-lg border border-brand/15 bg-white p-4">
                <div class="flex items-start justify-between gap-2">
                    <p class="font-semibold">{{ $site->name }}</p>
                    <span class="shrink-0 text-xs font-semibold {{ $site->is_active ? 'text-brand' : 'text-muted' }}">{{ $site->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </div>
                <p class="mt-1 text-xs text-muted">{{ \App\Models\PracticeSite::TYPES[$site->type] ?? $site->type }} · {{ $site->city }}</p>
                <div class="mt-2 flex flex-wrap gap-1">
                    @foreach ($site->studyPrograms as $program)
                        <span class="inline-flex items-center gap-1 rounded bg-brand-soft px-2 py-0.5 text-xs text-brand">
                            {{ $program->name }}
                            <span class="rounded bg-quota px-1.5 font-semibold text-ink">{{ $program->pivot->quota }}</span>
                        </span>
                    @endforeach
                </div>
                <div class="mt-3">
                    <x-admin.row-actions :edit="route('admin.practice-sites.edit', $site)" :delete="route('admin.practice-sites.destroy', $site)" :name="$site->name" />
                </div>
            </div>
        @empty
            <p class="rounded-lg border border-brand/15 bg-white p-6 text-center text-sm text-muted">Belum ada lahan praktik.</p>
        @endforelse
    </div>

    <div class="mt-5">{{ $sites->links() }}</div>
</x-layouts.admin>
