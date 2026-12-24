# Prompt frontend untuk OpenCode

Prompt ini diturunkan dari `docs/PRD.md` versi 1.0 dan desain di `design/`. Dikirim setelah model dan seeder selesai, supaya halaman langsung menampilkan data dari database.

## Prompt F1: Layout dan komponen

```text
Baca AGENTS.md, docs/PRD.md bagian 3 dan 8, docs/prompt-desain.md bagian "Gaya dasar", dan design/beranda.html. Kerjakan layout publik saja.

1. Di resources/css/app.css, daftarkan warna dan huruf dari tabel gaya dasar sebagai token Tailwind 4 lewat @theme: hijau, bata, kuning, hijau-muda, latar, teks, redup, font-serif, dan font-sans. Huruf diimpor dari paket @fontsource-variable yang sudah terpasang.
2. Aktifkan Alpine.js di resources/js/app.js.
3. Buat komponen Blade di resources/views/components: layouts/public (header, menu, footer), page-title, practice-card, quota-badge, dan empty-state.
4. Di bawah lebar 1024 px, menu berubah menjadi tombol yang membuka daftar menu dengan Alpine.js. Tombolnya punya aria-expanded dan minimal 44 px.
5. Footer memuat kalimat "Situs tugas kuliah. Kampus dan seluruh datanya fiktif."

Terakhir jalankan npm run build dan laporkan hasilnya.
```

## Prompt F2: Halaman publik

```text
Baca AGENTS.md, docs/PRD.md bagian 3 dan 8, dan semua berkas di design/. Layout dan komponen sudah ada, pakai yang itu.

1. Buat controller publik: HomeController, ProfileController, StudyProgramController, PracticeSiteController, PostController, AnnouncementController, FacilityController. Route publik mengikuti alamat di PRD bagian 3 dan memakai slug.
2. Filter lahan praktik (q, prodi, jenis, kota) lewat query string, boleh dipakai bersamaan, memakai whereLike untuk kata kunci dan withQueryString() untuk paginasi.
3. Lahan nonaktif serta berita dan pengumuman yang belum terbit menghasilkan 404.
4. Susunan tiap halaman mengikuti desain di design/. Halaman yang tidak punya desain sendiri memakai pola yang sama: judul halaman, daftar, paginasi.
5. Relasi yang tampil di daftar dimuat dengan with() atau withCount().

Terakhir jalankan npm run build dan php artisan route:list --except-vendor, lalu laporkan hasilnya.
```

## Kesalahan agen dan perbaikannya

| No | Prompt | Yang salah | Cara ketahuan | Perbaikan |
|:--|:--|:--|:--|:--|
