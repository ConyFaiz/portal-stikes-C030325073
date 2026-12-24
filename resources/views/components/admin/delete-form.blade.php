@props([
    'action',
    'name' => 'data ini',
    'label' => 'Hapus',
])

<div class="inline-block" x-data="{ open: false }">
    <x-form.button type="button" variant="danger" x-on:click="open = true">
        {{ $label }}
    </x-form.button>

    <div
        x-show="open"
        x-cloak
        x-on:keydown.escape.window="open = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-ink/60 p-4"
    >
        <div class="w-full max-w-md rounded-lg border border-brand/20 bg-white p-6" role="dialog" aria-modal="true" aria-label="Konfirmasi hapus">
            <h2 id="confirm-hapus" class="font-serif text-xl font-semibold text-brand">Konfirmasi hapus</h2>
            <p class="mt-2 text-sm text-muted">
                Yakin ingin menghapus <span class="font-semibold text-ink">{{ $name }}</span>? Tindakan ini tidak bisa dibatalkan.
            </p>
            <div class="mt-6 flex flex-wrap justify-end gap-2">
                <x-form.button type="button" variant="secondary" x-on:click="open = false">
                    Batal
                </x-form.button>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <x-form.button type="submit" variant="danger">
                        Ya, hapus
                    </x-form.button>
                </form>
            </div>
        </div>
    </div>
</div>
