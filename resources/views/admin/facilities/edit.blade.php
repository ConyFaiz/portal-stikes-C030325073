<x-layouts.admin title="Ubah fasilitas">
    <x-admin.facility-form :action="route('admin.facilities.update', $facility)" :facility="$facility" />
</x-layouts.admin>
