@props(['title' => 'Beranda'])

@php
    $menu = [
        ['label' => 'Beranda', 'path' => '/', 'active' => request()->is('/')],
        ['label' => 'Profil', 'path' => '/profil', 'active' => request()->is('profil*')],
        ['label' => 'Program Studi', 'path' => '/prodi', 'active' => request()->is('prodi*')],
        ['label' => 'Lahan Praktik', 'path' => '/lahan-praktik', 'active' => request()->is('lahan-praktik*')],
        ['label' => 'Berita', 'path' => '/berita', 'active' => request()->is('berita*')],
        ['label' => 'Pengumuman', 'path' => '/pengumuman', 'active' => request()->is('pengumuman*')],
        ['label' => 'Fasilitas', 'path' => '/fasilitas', 'active' => request()->is('fasilitas*')],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — STIKES Bina Meratus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface font-sans text-ink antialiased" x-data="{ menu: false }">
    <header class="sticky top-0 z-30 border-b border-brand/15 bg-white">
        <div class="mx-auto flex max-w-[1200px] items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <a href="/" class="min-w-0 focus:outline-none focus:ring-2 focus:ring-brand/40">
                <span class="block truncate font-serif text-lg font-semibold text-brand">STIKES Bina Meratus</span>
                <span class="hidden truncate text-xs text-muted sm:block">Sekolah Tinggi Ilmu Kesehatan · Kalimantan Selatan</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-5 lg:flex">
                @foreach ($menu as $item)
                    <a
                        href="{{ $item['path'] }}"
                        @if ($item['active']) aria-current="page" @endif
                        @class([
                            'border-b-2 pb-1 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-brand/40',
                            'border-brand text-brand' => $item['active'],
                            'border-transparent text-ink hover:text-brand' => ! $item['active'],
                        ])
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <button
                type="button"
                aria-expanded="false"
                aria-controls="public-mobile-menu"
                x-on:click="menu = !menu"
                x-bind:aria-expanded="menu ? 'true' : 'false'"
                x-bind:aria-label="menu ? 'Tutup menu' : 'Buka menu'"
                class="inline-flex min-h-11 min-w-11 shrink-0 items-center justify-center gap-2 rounded-lg border border-brand/25 bg-white px-3 text-sm font-semibold text-brand hover:bg-brand-soft focus:outline-none focus:ring-2 focus:ring-brand/40 lg:hidden"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <span>Menu</span>
            </button>
        </div>

        <nav
            id="public-mobile-menu"
            aria-label="Navigasi seluler"
            x-cloak
            x-show="menu"
            x-on:click.outside="menu = false"
            x-on:keydown.escape.window="menu = false"
            class="border-t border-brand/15 bg-white lg:hidden"
        >
            <div class="mx-auto flex max-w-[1200px] flex-col gap-1 px-4 py-2 sm:px-6">
                @foreach ($menu as $item)
                    <a
                        href="{{ $item['path'] }}"
                        x-on:click="menu = false"
                        @if ($item['active']) aria-current="page" @endif
                        @class([
                            'flex min-h-11 items-center rounded-lg px-3 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-brand/40',
                            'bg-brand-soft text-brand' => $item['active'],
                            'text-ink hover:bg-brand-soft' => ! $item['active'],
                        ])
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <main>{{ $slot }}</main>

    <footer class="bg-brand text-white">
        <div class="mx-auto max-w-[1200px] px-4 py-10 sm:px-6">
            <div class="grid grid-cols-1 gap-8 border-b border-white/20 pb-8 md:grid-cols-12">
                <div class="flex flex-col gap-2 md:col-span-5">
                    <p class="font-serif text-lg font-semibold">STIKES Bina Meratus</p>
                    <p class="text-sm text-brand-soft">Jl. Panglima Batur Barat No. 42, Banjarbaru, Kalimantan Selatan 70711</p>
                </div>

                <div class="flex flex-col gap-2 md:col-span-3">
                    <p class="font-serif text-base font-semibold">Kontak</p>
                    <p class="text-sm text-brand-soft">Telepon: (0511) 477-0192</p>
                    <p class="text-sm text-brand-soft">Email: info@bina-meratus.test</p>
                    <p class="text-sm text-brand-soft">Senin–Jumat, 08.00–16.00 WITA</p>
                </div>

                <div class="flex flex-col gap-2 md:col-span-4">
                    <p class="font-serif text-base font-semibold">Menu</p>
                    <nav aria-label="Menu footer" class="grid grid-cols-2 gap-2">
                        @foreach ($menu as $item)
                            <a href="{{ $item['path'] }}" class="text-sm text-brand-soft underline hover:text-white focus:outline-none focus:ring-2 focus:ring-quota">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>

            <div class="flex flex-col gap-2 pt-6 text-sm text-brand-soft sm:flex-row sm:items-center sm:justify-between">
                <p>Situs tugas kuliah. Kampus dan seluruh datanya fiktif.</p>
                <p>© 2026 STIKES Bina Meratus · <a href="{{ route('login') }}" class="underline hover:text-white focus:outline-none focus:ring-2 focus:ring-quota">Masuk admin</a></p>
            </div>
        </div>
    </footer>
</body>
</html>
