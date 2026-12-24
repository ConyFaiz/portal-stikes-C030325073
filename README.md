# Portal STIKES Bina Meratus

UAS Praktik Web, Project 4: portal sekolah tinggi kesehatan dengan info lahan praktik klinik per prodi.

Muhammad Cony Faiz Darain, C030325073, kelas 3E Teknik Informatika. Kampus dan seluruh datanya fiktif.

## Fitur

- **Publik:** beranda dengan pencari lahan praktik, profil, program studi, lahan praktik, berita, pengumuman, dan fasilitas.
- **Lahan praktik:** filter prodi, jenis, kota/kabupaten, dan kata kunci. Tiap lahan memuat kuota per prodi.
- **Admin:** mengelola semua modul. **Editor:** hanya berita dan pengumuman, selain itu ditolak dengan 403.

## Teknologi

Laravel 13, Blade, Tailwind CSS 4, dan Alpine.js. Database MySQL saat pengembangan dan PostgreSQL Supabase saat online. Foto disimpan di Supabase Storage, dan aplikasi berjalan di Vercel.

## Menjalankan di komputer sendiri

1. `composer install` dan `npm install`
2. Salin `.env.example` menjadi `.env`, lalu isi koneksi database, `ADMIN_PASSWORD`, dan `EDITOR_PASSWORD`
3. `php artisan key:generate`
4. `php artisan storage:link`
5. `php artisan migrate --seed`
6. `npm run build`, lalu `php artisan serve`

Test dijalankan dengan `php artisan test`.

## Dokumen

| Berkas | Isi |
|:--|:--|
| `docs/PRD.md` | Fitur, hak akses, data, dan kriteria selesai |
| `AGENTS.md` | Aturan kerja untuk agen AI |
| `docs/prompt-*.md` | Prompt desain, frontend, dan backend, beserta kesalahan agen dan perbaikannya |
| `design/` | Ekspor desain dari Google Stitch lewat MCP |
| `docs/screenshots/` | Tangkapan layar desain, aplikasi, dan bukti |
