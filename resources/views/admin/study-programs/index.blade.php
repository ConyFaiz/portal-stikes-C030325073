<x-layouts.admin title="Program Studi">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-admin.search-form :action="route('admin.study-programs.index')" :search="$search" placeholder="Cari nama program studi" />
        <x-form.button as="a" :href="route('admin.study-programs.create')">Tambah program studi</x-form.button>
    </div>

    <div class="mt-5 hidden overflow-hidden rounded-lg border border-brand/15 bg-white md:block">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-brand/15 bg-brand-soft text-brand">
                <tr>
                    <th class="px-4 py-3 font-semibold">Nama</th>
                    <th class="px-4 py-3 font-semibold">Jenjang</th>
                    <th class="px-4 py-3 font-semibold">Lahan praktik</th>
                    <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand/10">
                @forelse ($programs as $program)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $program->name }}</td>
                        <td class="px-4 py-3 text-muted">{{ $program->degree }}</td>
                        <td class="px-4 py-3 text-muted">{{ $program->practice_sites_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <x-admin.row-actions :edit="route('admin.study-programs.edit', $program)" :delete="route('admin.study-programs.destroy', $program)" :name="$program->name" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-muted">Belum ada program studi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5 space-y-3 md:hidden">
        @forelse ($programs as $program)
            <div class="rounded-lg border border-brand/15 bg-white p-4">
                <p class="font-semibold">{{ $program->degree }} {{ $program->name }}</p>
                <p class="mt-1 text-xs text-muted">{{ $program->practice_sites_count }} lahan praktik</p>
                <div class="mt-3">
                    <x-admin.row-actions :edit="route('admin.study-programs.edit', $program)" :delete="route('admin.study-programs.destroy', $program)" :name="$program->name" />
                </div>
            </div>
        @empty
            <p class="rounded-lg border border-brand/15 bg-white p-6 text-center text-sm text-muted">Belum ada program studi.</p>
        @endforelse
    </div>

    <div class="mt-5">{{ $programs->links() }}</div>
</x-layouts.admin>
