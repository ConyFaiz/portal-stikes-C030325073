@props(['action', 'announcement' => null])

<form method="POST" action="{{ $action }}" class="space-y-5 rounded-lg border border-brand/15 bg-white p-5 sm:p-6">
    @csrf
    @if ($announcement)
        @method('PUT')
    @endif

    <x-form.input name="title" label="Judul" :value="$announcement?->title" required maxlength="150" />
    <x-form.textarea name="body" label="Isi pengumuman" :value="$announcement?->body" :rows="8" required />
    <x-form.input name="published_at" label="Waktu terbit" type="datetime-local" :value="$announcement?->published_at?->format('Y-m-d\TH:i')" hint="Kosongkan jika belum ingin diterbitkan." />

    <div class="flex flex-wrap gap-2">
        <x-form.button>Simpan</x-form.button>
        <x-form.button as="a" :href="route('admin.announcements.index')" variant="secondary">Batal</x-form.button>
    </div>
</form>
