<x-layouts.admin title="Berita">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-admin.search-form :action="route('admin.posts.index')" :search="$search" placeholder="Cari judul berita" />
        <x-form.button as="a" :href="route('admin.posts.create')">Tambah berita</x-form.button>
    </div>

    <div class="mt-5 hidden overflow-hidden rounded-lg border border-brand/15 bg-white md:block">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-brand/15 bg-brand-soft text-brand">
                <tr>
                    <th class="px-4 py-3 font-semibold">Judul</th>
                    <th class="px-4 py-3 font-semibold">Penulis</th>
                    <th class="px-4 py-3 font-semibold">Waktu terbit</th>
                    <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand/10">
                @forelse ($posts as $post)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $post->title }}</td>
                        <td class="px-4 py-3 text-muted">{{ $post->user?->name }}</td>
                        <td class="px-4 py-3 text-muted">{{ $post->published_at?->format('d/m/Y H:i') ?? 'Belum terbit' }}</td>
                        <td class="px-4 py-3 text-right">
                            <x-admin.row-actions :edit="route('admin.posts.edit', $post)" :delete="route('admin.posts.destroy', $post)" :name="$post->title" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-muted">Belum ada berita.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5 space-y-3 md:hidden">
        @forelse ($posts as $post)
            <div class="rounded-lg border border-brand/15 bg-white p-4">
                <p class="font-semibold">{{ $post->title }}</p>
                <p class="mt-1 text-xs text-muted">{{ $post->user?->name }} · {{ $post->published_at?->format('d/m/Y H:i') ?? 'Belum terbit' }}</p>
                <div class="mt-3">
                    <x-admin.row-actions :edit="route('admin.posts.edit', $post)" :delete="route('admin.posts.destroy', $post)" :name="$post->title" />
                </div>
            </div>
        @empty
            <p class="rounded-lg border border-brand/15 bg-white p-6 text-center text-sm text-muted">Belum ada berita.</p>
        @endforelse
    </div>

    <div class="mt-5">{{ $posts->links() }}</div>
</x-layouts.admin>
