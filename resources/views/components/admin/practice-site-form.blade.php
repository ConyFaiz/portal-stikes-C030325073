@props(['action', 'site' => null, 'programs' => []])

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if ($site)
        @method('PUT')
    @endif

    <div class="space-y-5 rounded-lg border border-brand/15 bg-white p-5 sm:p-6">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <x-form.input name="name" label="Nama lahan praktik" :value="$site?->name" required maxlength="150" />
            <x-form.select name="type" label="Jenis lahan" :options="\App\Models\PracticeSite::TYPES" :value="$site?->type" required />
            <x-form.input name="city" label="Kota / kabupaten" :value="$site?->city" required maxlength="150" />
            <x-form.input name="phone" label="Telepon" :value="$site?->phone" maxlength="20" hint="Boleh kosong, paling panjang 20 karakter." />
        </div>
        <x-form.textarea name="address" label="Alamat" :value="$site?->address" :rows="2" required />
        <x-form.textarea name="services" label="Layanan" :value="$site?->services" :rows="3" required />

        @if ($site?->photo_path)
            <div>
                <p class="mb-1 text-sm font-semibold text-ink">Foto saat ini</p>
                <x-admin.image :path="$site->photo_path" :alt="$site->name" class="h-28 w-48 rounded-lg border border-brand/15 object-cover" />
            </div>
        @endif
        <x-form.file name="photo" :label="$site?->photo_path ? 'Ganti foto' : 'Foto'" />

        <label class="flex items-center gap-2 text-sm font-semibold text-ink">
            <input type="checkbox" name="is_active" value="1" @checked(old('name') === null ? ($site?->is_active ?? true) : old('is_active')) class="h-4 w-4 rounded border-brand/30 text-brand focus:ring-brand">
            Aktif (tampil di halaman publik)
        </label>
        @error('is_active')
            <p class="text-sm font-medium text-accent" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <fieldset class="rounded-lg border border-brand/15 bg-white p-5 sm:p-6">
        <legend class="px-1 font-serif text-base font-semibold text-brand">Program studi dan kuota</legend>
        @error('programs')
            <p class="mb-3 text-sm font-medium text-accent" role="alert">{{ $message }}</p>
        @enderror
        <div class="mt-2 space-y-2">
            @forelse ($programs as $program)
                @php
                    $pivot = $site?->studyPrograms->firstWhere('id', $program->id)?->pivot;
                    $checked = old("programs.{$program->id}.selected", $pivot ? '1' : null) === '1';
                @endphp
                <div
                    class="flex flex-wrap items-center gap-3 rounded-lg border border-brand/15 bg-surface px-3 py-2"
                    x-data="{ active: {{ $checked ? 'true' : 'false' }} }"
                >
                    <label class="flex flex-1 items-center gap-2 text-sm font-medium text-ink">
                        <input
                            type="checkbox"
                            name="programs[{{ $program->id }}][selected]"
                            value="1"
                            x-model="active"
                            @checked($checked)
                            class="h-4 w-4 rounded border-brand/30 text-brand focus:ring-brand"
                        >
                        <span>{{ $program->name }}</span>
                    </label>
                    <div class="flex items-center gap-2">
                        <label for="quota-{{ $program->id }}" class="text-xs font-semibold text-muted">Kuota</label>
                        <input
                            id="quota-{{ $program->id }}"
                            type="number"
                            name="programs[{{ $program->id }}][quota]"
                            min="1"
                            max="200"
                            value="{{ old("programs.{$program->id}.quota", $pivot?->quota) }}"
                            x-bind:disabled="! active"
                            class="w-24 rounded-lg border border-brand/25 bg-white px-2 py-1.5 text-sm text-ink disabled:bg-brand-soft/40 disabled:text-muted focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                        >
                    </div>
                    @error("programs.{$program->id}.quota")
                        <p class="w-full text-sm font-medium text-accent" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            @empty
                <p class="text-sm text-muted">Belum ada program studi. Tambahkan program studi terlebih dahulu.</p>
            @endforelse
        </div>
    </fieldset>

    <div class="flex flex-wrap gap-2">
        <x-form.button>Simpan</x-form.button>
        <x-form.button as="a" :href="route('admin.practice-sites.index')" variant="secondary">Batal</x-form.button>
    </div>
</form>
