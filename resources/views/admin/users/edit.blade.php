<x-layouts.admin title="Ubah pengguna">
    <x-admin.user-form :action="route('admin.users.update', $user)" :user="$user" />
</x-layouts.admin>
