<x-layouts.admin title="Ubah pengumuman">
    <x-admin.announcement-form :action="route('admin.announcements.update', $announcement)" :announcement="$announcement" />
</x-layouts.admin>
