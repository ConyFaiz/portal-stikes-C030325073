<x-layouts.admin title="Profil Kampus">
    <p class="text-sm text-muted">Ubah teks yang tampil di halaman publik. Hanya ada satu baris profil kampus.</p>

    <form method="POST" action="{{ route('admin.campus-profile.update') }}" enctype="multipart/form-data" class="mt-5 space-y-5 rounded-lg border border-brand/15 bg-white p-5 sm:p-6">
        @csrf
        @method('PUT')

        <x-form.input name="hero_title" label="Judul hero" :value="$profile->hero_title" required maxlength="150" />
        <x-form.textarea name="hero_text" label="Teks hero" :value="$profile->hero_text" :rows="2" required />
        <x-form.input name="head_name" label="Nama ketua" :value="$profile->head_name" required maxlength="150" />

        @if ($profile->head_photo_path)
            <div>
                <p class="mb-1 text-sm font-semibold text-ink">Foto ketua saat ini</p>
                <x-admin.image :path="$profile->head_photo_path" :alt="$profile->head_name" class="h-28 w-28 rounded-lg border border-brand/15 object-cover" />
            </div>
        @endif
        <x-form.file name="head_photo" label="Ganti foto ketua" />

        <x-form.textarea name="welcome" label="Sambutan ketua" :value="$profile->welcome" :rows="5" required />
        <x-form.textarea name="vision" label="Visi" :value="$profile->vision" :rows="3" required />
        <x-form.textarea name="mission" label="Misi" :value="$profile->mission" :rows="4" required />

        <x-form.button>Simpan perubahan</x-form.button>
    </form>
</x-layouts.admin>
