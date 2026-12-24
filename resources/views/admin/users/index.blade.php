<x-layouts.admin title="Pengguna">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-admin.search-form :action="route('admin.users.index')" :search="$search" placeholder="Cari nama atau email" />
        <x-form.button as="a" :href="route('admin.users.create')">Tambah pengguna</x-form.button>
    </div>

    <div class="mt-5 hidden overflow-hidden rounded-lg border border-brand/15 bg-white md:block">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-brand/15 bg-brand-soft text-brand">
                <tr>
                    <th class="px-4 py-3 font-semibold">Nama</th>
                    <th class="px-4 py-3 font-semibold">Email</th>
                    <th class="px-4 py-3 font-semibold">Role</th>
                    <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand/10">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-muted">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-muted">{{ ucfirst($user->role) }}</td>
                        <td class="px-4 py-3 text-right">
                            <x-admin.row-actions :edit="route('admin.users.edit', $user)" :delete="route('admin.users.destroy', $user)" :name="$user->name" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-muted">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5 space-y-3 md:hidden">
        @forelse ($users as $user)
            <div class="rounded-lg border border-brand/15 bg-white p-4">
                <p class="font-semibold">{{ $user->name }}</p>
                <p class="mt-1 text-xs text-muted">{{ $user->email }} · {{ ucfirst($user->role) }}</p>
                <div class="mt-3">
                    <x-admin.row-actions :edit="route('admin.users.edit', $user)" :delete="route('admin.users.destroy', $user)" :name="$user->name" />
                </div>
            </div>
        @empty
            <p class="rounded-lg border border-brand/15 bg-white p-6 text-center text-sm text-muted">Belum ada pengguna.</p>
        @endforelse
    </div>

    <div class="mt-5">{{ $users->links() }}</div>
</x-layouts.admin>
