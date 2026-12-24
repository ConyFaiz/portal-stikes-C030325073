@props(['action', 'user' => null])

<form method="POST" action="{{ $action }}" class="space-y-5 rounded-lg border border-brand/15 bg-white p-5 sm:p-6">
    @csrf
    @if ($user)
        @method('PUT')
    @endif

    <x-form.input name="name" label="Nama" :value="$user?->name" required maxlength="150" />
    <x-form.input name="email" label="Email" type="email" :value="$user?->email" required autocomplete="email" />
    <x-form.input
        name="password"
        label="Kata sandi"
        type="password"
        value=""
        :required="! $user"
        :hint="$user ? 'Kosongkan jika tidak ingin mengubah kata sandi.' : 'Minimal 8 karakter.'"
        autocomplete="new-password"
    />
    <x-form.select
        name="role"
        label="Role"
        :options="['admin' => 'Admin', 'editor' => 'Editor']"
        :value="$user?->role ?? 'editor'"
        required
    />

    <div class="flex flex-wrap gap-2">
        <x-form.button>Simpan</x-form.button>
        <x-form.button as="a" :href="route('admin.users.index')" variant="secondary">Batal</x-form.button>
    </div>
</form>
