@props(['facility', 'imageClass' => 'h-48'])

<figure {{ $attributes->merge(['class' => 'flex flex-col overflow-hidden rounded-lg border border-brand/15 bg-white']) }}>
    <x-admin.image
        :path="$facility->photo_path"
        :alt="'Foto fasilitas: '.$facility->name"
        :class="$imageClass.' w-full object-cover'"
    />
    <figcaption class="flex flex-col gap-1 border-t border-brand/15 p-4">
        <h3 class="font-serif text-lg font-semibold text-ink">{{ $facility->name }}</h3>
        <p class="whitespace-pre-line text-sm text-muted">{{ $facility->description }}</p>
    </figcaption>
</figure>
