<x-layouts.admin title="Dasbor">
    <p class="text-sm text-muted">Ringkasan data yang dapat dikelola oleh akun Anda.</p>

    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($counts as $label => $total)
            <div class="rounded-lg border border-brand/15 bg-white p-5">
                <p class="text-sm font-semibold text-muted">{{ $label }}</p>
                <p class="mt-2 font-serif text-3xl font-semibold text-brand">{{ $total }}</p>
            </div>
        @endforeach
    </div>
</x-layouts.admin>
