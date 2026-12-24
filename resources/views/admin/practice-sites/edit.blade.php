<x-layouts.admin title="Ubah lahan praktik">
    <x-admin.practice-site-form :action="route('admin.practice-sites.update', $practiceSite)" :site="$practiceSite" :programs="$programs" />
</x-layouts.admin>
