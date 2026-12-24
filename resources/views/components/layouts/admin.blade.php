@props(['title' => 'Admin'])

@php
    $isAdmin = auth()->user()->isAdmin();
    $menu = [
        ['label' => 'Dasbor', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'allow' => true],
        ['label' => 'Berita', 'route' => 'admin.posts.index', 'pattern' => 'admin.posts.*', 'allow' => true],
        ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'pattern' => 'admin.announcements.*', 'allow' => true],
        ['label' => 'Lahan Praktik', 'route' => 'admin.practice-sites.index', 'pattern' => 'admin.practice-sites.*', 'allow' => $isAdmin],
        ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'pattern' => 'admin.study-programs.*', 'allow' => $isAdmin],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'pattern' => 'admin.facilities.*', 'allow' => $isAdmin],
        ['label' => 'Profil Kampus', 'route' => 'admin.campus-profile.edit', 'pattern' => 'admin.campus-profile.*', 'allow' => $isAdmin],
        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'allow' => $isAdmin],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — Admin STIKES Bina Meratus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface font-sans text-ink" x-data="{ menu: false }">
    <header class="sticky top-0 z-30 flex items-center justify-between border-b border-brand/15 bg-white px-4 py-3 lg:hidden">
        <span class="font-serif text-base font-semibold text-brand">STIKES Bina Meratus</span>
        <button
            type="button"
            x-on:click="menu = !menu"
            x-bind:aria-expanded="menu"
            aria-controls="admin-sidebar"
            class="rounded-lg border border-brand/25 px-3 py-1.5 text-sm font-semibold text-brand focus:outline-none focus:ring-2 focus:ring-brand/30"
        >
            Menu
        </button>
    </header>

    <div class="flex min-h-screen flex-col lg:flex-row">
        <aside
            id="admin-sidebar"
            x-bind:class="menu ? 'block' : 'hidden lg:block'"
            class="border-b border-brand/15 bg-brand text-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-64 lg:shrink-0 lg:flex-col lg:overflow-y-auto lg:border-b-0"
        >
            <div class="hidden border-b border-white/20 px-5 py-5 lg:block">
                <p class="font-serif text-lg font-semibold">STIKES Bina Meratus</p>
                <p class="text-xs text-brand-soft">Panel administrasi</p>
            </div>

            <nav aria-label="Menu admin" class="flex flex-col gap-1 p-3">
                @foreach ($menu as $item)
                    @continue(! $item['allow'])
                    <a
                        href="{{ route($item['route']) }}"
                        @class([
                            'rounded-lg px-3 py-2 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-quota',
                            'bg-white text-brand' => request()->routeIs($item['pattern']),
                            'text-white hover:bg-white/10' => ! request()->routeIs($item['pattern']),
                        ])
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto border-t border-white/20 px-4 py-4 text-sm">
                <p class="font-semibold">{{ auth()->user()->name }}</p>
                <p class="text-xs text-brand-soft">{{ ucfirst(auth()->user()->role) }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="rounded-lg border border-white/40 px-3 py-1.5 text-xs font-semibold text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-quota">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <main class="min-w-0 flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-6xl">
                <h1 class="font-serif text-2xl font-semibold text-brand">{{ $title }}</h1>
                <div class="mt-5">
                    <x-admin.alert />
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>
</body>
</html>
