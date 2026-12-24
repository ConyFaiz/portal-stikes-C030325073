@props(['action', 'search' => '', 'placeholder' => 'Cari...'])

<form method="GET" action="{{ $action }}" class="flex flex-wrap items-center gap-2">
    <label for="q" class="sr-only">Kata kunci pencarian</label>
    <input
        id="q"
        name="q"
        type="search"
        value="{{ $search }}"
        placeholder="{{ $placeholder }}"
        class="w-full rounded-lg border border-brand/25 bg-white px-3 py-2 text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20 sm:w-64"
    >
    <x-form.button type="submit" variant="secondary">Cari</x-form.button>
</form>
