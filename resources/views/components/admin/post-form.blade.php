@props(['action', 'post' => null])

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5 rounded-lg border border-brand/15 bg-white p-5 sm:p-6">
    @csrf
    @if ($post)
        @method('PUT')
    @endif

    <x-form.input name="title" label="Judul" :value="$post?->title" required maxlength="150" />
    <x-form.textarea name="excerpt" label="Ringkasan" :value="$post?->excerpt" :rows="2" />
    <x-form.textarea name="body" label="Isi berita" :value="$post?->body" :rows="8" required />
    <x-form.input name="published_at" label="Waktu terbit" type="datetime-local" :value="$post?->published_at?->format('Y-m-d\TH:i')" hint="Kosongkan jika belum ingin diterbitkan." />

    @if ($post?->cover_path)
        <div>
            <p class="mb-1 text-sm font-semibold text-ink">Sampul saat ini</p>
            <x-admin.image :path="$post->cover_path" :alt="$post->title" class="h-28 w-48 rounded-lg border border-brand/15 object-cover" />
        </div>
    @endif
    <x-form.file name="cover" :label="$post?->cover_path ? 'Ganti sampul' : 'Sampul'" />

    <div class="flex flex-wrap gap-2">
        <x-form.button>Simpan</x-form.button>
        <x-form.button as="a" :href="route('admin.posts.index')" variant="secondary">Batal</x-form.button>
    </div>
</form>
