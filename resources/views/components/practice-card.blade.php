@props([
    'site',
    'href' => null,
])

@php
    $photoUrl = $site->photo_path
        ? \Illuminate\Support\Facades\Storage::disk(config('filesystems.media'))->url($site->photo_path)
        : null;
    $typeLabel = \App\Models\PracticeSite::TYPES[$site->type] ?? $site->type;
    $link = $href ?? '/lahan-praktik/' . $site->slug;
@endphp

<article {{ $attributes->merge(['class' => 'flex flex-col overflow-hidden rounded-lg border border-brand/15 bg-white']) }}>
    @if ($photoUrl)
        <img src="{{ $photoUrl }}" alt="Foto {{ $site->name }}" class="h-44 w-full object-cover">
    @else
        <div class="flex h-44 w-full items-center justify-center bg-brand-soft text-sm font-semibold text-brand">
            Foto {{ $typeLabel }}
        </div>
    @endif

    <div class="flex flex-1 flex-col gap-3 p-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-brand">{{ $typeLabel }}</p>
            <h3 class="mt-1 font-serif text-xl font-semibold text-ink">
                <a href="{{ $link }}" class="hover:text-brand focus:outline-none focus:ring-2 focus:ring-brand/40">{{ $site->name }}</a>
            </h3>
            <p class="mt-1 text-sm text-muted">{{ $site->city }}</p>
        </div>

        @if ($site->studyPrograms->isNotEmpty())
            <div class="mt-auto flex flex-wrap gap-1.5">
                @foreach ($site->studyPrograms as $program)
                    <x-quota-badge :label="$program->name" :quota="$program->pivot->quota" />
                @endforeach
            </div>
        @endif
    </div>
</article>
