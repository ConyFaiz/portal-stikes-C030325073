@props(['edit', 'delete', 'name'])

<div class="flex flex-wrap items-center gap-2">
    <x-form.button as="a" :href="$edit" variant="secondary">Ubah</x-form.button>
    <x-admin.delete-form :action="$delete" :name="$name" />
</div>
