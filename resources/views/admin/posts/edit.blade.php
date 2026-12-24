<x-layouts.admin title="Ubah berita">
    <x-admin.post-form :action="route('admin.posts.update', $post)" :post="$post" />
</x-layouts.admin>
