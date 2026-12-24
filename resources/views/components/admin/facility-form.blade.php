@props(['action', 'facility' => null])

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5 rounded-lg border border-brand/15 bg-white p-5 sm:p-6">
    @csrf
    @if ($facility)
        @method('PUT')
    @endif

    <x-form.input name="name" label="Nama fasilitas" :value="$facility?->name" required maxlength="150" />
    <x-form.textarea name="description" label="Deskripsi" :value="$facility?->description" :rows="4" required />

    @if ($facility?->photo_path)
        <div>
            <p class="mb-1 text-sm font-semibold text-ink">Foto saat ini</p>
            <x-admin.image :path="$facility->photo_path" :alt="$facility->name" class="h-28 w-48 rounded-lg border border-brand/15 object-cover" />
        </div>
    @endif
    <x-form.file name="photo" :label="$facility?->photo_path ? 'Ganti foto' : 'Foto'" />

    <div class="flex flex-wrap gap-2">
        <x-form.button>Simpan</x-form.button>
        <x-form.button as="a" :href="route('admin.facilities.index')" variant="secondary">Batal</x-form.button>
    </div>
</form>
