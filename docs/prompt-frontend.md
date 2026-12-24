# Prompt frontend untuk OpenCode

Prompt ini diturunkan dari `docs/PRD.md` versi 1.0 dan desain di `design/`. Dikirim setelah model dan seeder selesai, supaya halaman langsung menampilkan data dari database.

## Prompt F1: Layout dan komponen

```text
Baca AGENTS.md, docs/PRD.md bagian 3 dan 8, docs/prompt-desain.md bagian "Gaya dasar", dan design/beranda.html. Kerjakan layout publik saja.

1. Token warna dan huruf sudah ada di resources/css/app.css (brand, brand-soft, accent, quota, surface, ink, muted, font-serif, font-sans) dan Alpine.js sudah aktif. Pakai yang itu, jangan membuat token baru.
2. Lebar isi maksimal 1200 px. Judul memakai font-serif. Tombol utama memakai accent, badge kuota memakai quota dengan teks ink.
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
6. Gambar diambil lewat komponen x-admin.image kalau cocok, atau Storage::disk(config('filesystems.media'))->url(). Tiap gambar punya alt, dan data tanpa foto tetap tampil rapi.
7. Isi teks dari database ditampilkan dengan {{ }}; baris baru dijaga dengan class whitespace-pre-line. Hapus resources/views/welcome.blade.php setelah beranda jadi.

Terakhir jalankan npm run build dan php artisan route:list --except-vendor, lalu laporkan hasilnya.
```

## Kesalahan agen dan perbaikannya

| No | Prompt | Yang salah | Cara ketahuan | Perbaikan |
|:--|:--|:--|:--|:--|
| 1 | F2 | Filter lahan praktik memaksa nilai query menjadi teks, padahal `?q[]=x` berisi array | Membaca `PracticeSiteController` | Nilai yang bukan teks dianggap kosong; alamat itu menghasilkan 200 |
| 2 | F2 | `welcome.blade.php` tidak terhapus karena perintah `rm` dilarang di `opencode.json` | Laporan akhir agen | Berkas dihapus manual, larangan `rm` tetap dipasang |
| 3 | F2 | Halaman 403 dan 404 masih bawaan Laravel: berbahasa Inggris dan tanpa tautan kembali | Membuka halaman pengguna sebagai editor di browser | Ditambah tampilan 403, 404, 419, dan 500 dengan layout situs |
| 4 | F2 | Panah menempel pada teks "Baca selengkapnya" dan "Lihat detail" | Tangkapan layar 360 px | Panah diberi jarak dengan `ml-1` |
