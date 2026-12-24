<x-layouts.admin title="Fasilitas">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-admin.search-form :action="route('admin.facilities.index')" :search="$search" placeholder="Cari nama fasilitas" />
        <x-form.button as="a" :href="route('admin.facilities.create')">Tambah fasilitas</x-form.button>
    </div>

    <div class="mt-5 hidden overflow-hidden rounded-lg border border-brand/15 bg-white md:block">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-brand/15 bg-brand-soft text-brand">
                <tr>
                    <th class="px-4 py-3 font-semibold">Foto</th>
                    <th class="px-4 py-3 font-semibold">Nama</th>
                    <th class="px-4 py-3 font-semibold">Deskripsi</th>
                    <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand/10">
                @forelse ($facilities as $facility)
                    <tr>
                        <td class="px-4 py-3"><x-admin.image :path="$facility->photo_path" :alt="$facility->name" /></td>
                        <td class="px-4 py-3 font-medium">{{ $facility->name }}</td>
                        <td class="px-4 py-3 text-muted">{{ \Illuminate\Support\Str::limit($facility->description, 80) }}</td>
                        <td class="px-4 py-3 text-right">
                            <x-admin.row-actions :edit="route('admin.facilities.edit', $facility)" :delete="route('admin.facilities.destroy', $facility)" :name="$facility->name" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-muted">Belum ada fasilitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5 space-y-3 md:hidden">
        @forelse ($facilities as $facility)
            <div class="rounded-lg border border-brand/15 bg-white p-4">
                <div class="flex gap-3">
                    <x-admin.image :path="$facility->photo_path" :alt="$facility->name" class="h-16 w-20 shrink-0 rounded-lg border border-brand/15 object-cover" />
                    <div class="min-w-0">
                        <p class="font-semibold">{{ $facility->name }}</p>
                        <p class="mt-1 text-xs text-muted">{{ \Illuminate\Support\Str::limit($facility->description, 100) }}</p>
                    </div>
                </div>
                <div class="mt-3">
                    <x-admin.row-actions :edit="route('admin.facilities.edit', $facility)" :delete="route('admin.facilities.destroy', $facility)" :name="$facility->name" />
                </div>
            </div>
        @empty
            <p class="rounded-lg border border-brand/15 bg-white p-6 text-center text-sm text-muted">Belum ada fasilitas.</p>
        @endforelse
    </div>

    <div class="mt-5">{{ $facilities->links() }}</div>
</x-layouts.admin>
