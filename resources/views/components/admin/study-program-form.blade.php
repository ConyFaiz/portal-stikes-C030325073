@props(['action', 'program' => null])

<form method="POST" action="{{ $action }}" class="space-y-5 rounded-lg border border-brand/15 bg-white p-5 sm:p-6">
    @csrf
    @if ($program)
        @method('PUT')
    @endif

    <x-form.input name="name" label="Nama program studi" :value="$program?->name" required maxlength="150" />
    <x-form.input name="degree" label="Jenjang" :value="$program?->degree" required maxlength="150" hint="Contoh: S1, D3, atau D4." />
    <x-form.textarea name="description" label="Deskripsi" :value="$program?->description" :rows="5" required />

    <div class="flex flex-wrap gap-2">
        <x-form.button>Simpan</x-form.button>
        <x-form.button as="a" :href="route('admin.study-programs.index')" variant="secondary">Batal</x-form.button>
    </div>
</form>
