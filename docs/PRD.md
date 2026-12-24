# PRD Portal STIKES Bina Meratus

| | |
|:--|:--|
| Proyek | UAS Praktik Web, Project 4: Sekolah tinggi kesehatan |
| Modul khusus | Info lahan praktik klinik per prodi (`practice_sites`) |
| Penyusun | Muhammad Cony Faiz Darain, C030325073, kelas 3E |
| Dosen pengampu | Arifin Noor Asyikin |
| Versi | 1.0, 24 Desember 2026 |
| Batas kumpul | 29 Desember 2026 |

STIKES Bina Meratus adalah kampus fiktif. Nama lahan praktik, alamat, orang, dan angka di dalamnya juga data contoh. Footer situs wajib menampilkan keterangan ini.

## 1. Masalah dan tujuan

Mahasiswa kesehatan wajib praktik di rumah sakit, puskesmas, klinik, apotek, atau laboratorium. Info lahan praktik biasanya tersebar di grup chat dan papan pengumuman, jadi mahasiswa sulit tahu lahan mana yang menerima prodinya dan berapa kuotanya.

Portal ini punya dua tujuan:

1. Pengunjung menemukan lahan praktik untuk prodi tertentu dalam paling banyak dua klik dari beranda.
2. Staf kampus memperbarui isi portal sendiri tanpa mengubah kode.

## 2. Pengguna

| Pengguna | Kebutuhan utama | Login |
|:--|:--|:--|
| Mahasiswa | Mencari lahan praktik sesuai prodi, melihat kuota dan kontak | Tidak |
| Calon mahasiswa dan orang tua | Mengenal prodi, fasilitas, dan tempat praktik | Tidak |
| Editor (staf humas) | Menulis berita dan pengumuman | Ya |
| Admin (staf akademik) | Mengelola semua data dan akun | Ya |

## 3. Fitur publik

| Kode | Halaman | Alamat | Isi |
|:--|:--|:--|:--|
| P1 | Beranda | `/` | Hero dengan pencari lahan praktik, sambutan ketua, daftar prodi, 3 berita terbaru, 3 pengumuman terbaru, fasilitas, footer |
| P2 | Profil | `/profil` | Sambutan lengkap, visi, dan misi |
| P3 | Program studi | `/prodi`, `/prodi/{slug}` | Daftar prodi. Halaman detail memuat deskripsi dan lahan praktik prodi itu |
| P4 | Lahan praktik | `/lahan-praktik` | Daftar lahan dengan filter prodi, jenis, kota/kabupaten, dan kata kunci |
| P5 | Detail lahan praktik | `/lahan-praktik/{slug}` | Foto, alamat, kontak, layanan, kuota tiap prodi, dan 3 lahan praktik lain |
| P6 | Berita | `/berita`, `/berita/{slug}` | Daftar dan isi berita yang sudah terbit |
| P7 | Pengumuman | `/pengumuman`, `/pengumuman/{slug}` | Daftar dan isi pengumuman yang sudah terbit |
| P8 | Fasilitas | `/fasilitas` | Foto dan deskripsi fasilitas |

Aturan halaman publik:

- Daftar lahan praktik, berita, dan pengumuman memakai paginasi 9 data per halaman.
- Filter lahan praktik memakai query string, misalnya `/lahan-praktik?prodi=s1-keperawatan&jenis=puskesmas`. Hasil filter jadi bisa dibagikan sebagai tautan dan tetap terpasang saat pindah halaman.
- Hanya lahan berstatus aktif serta konten yang waktu terbitnya sudah lewat yang tampil. Selain itu alamatnya menghasilkan 404.
- Kalau filter tidak menemukan data, halaman menampilkan pesan dan tombol hapus filter.

## 4. Fitur admin

Semua halaman admin berada di bawah `/admin` dan wajib login.

| Kode | Modul | Isi |
|:--|:--|:--|
| A1 | Login dan logout | Email dan kata sandi, dibatasi 5 percobaan per menit |
| A2 | Dasbor | Jumlah data tiap modul yang boleh diakses pengguna |
| A3 | Berita | CRUD, gambar sampul, waktu terbit |
| A4 | Pengumuman | CRUD, waktu terbit |
| A5 | Lahan praktik | CRUD, pencarian nama, foto, status aktif, pilihan prodi beserta kuotanya |
| A6 | Program studi | CRUD |
| A7 | Fasilitas | CRUD, foto |
| A8 | Profil kampus | Ubah teks hero, sambutan, foto ketua, visi, dan misi (satu baris data, tanpa tambah dan hapus) |
| A9 | Pengguna | CRUD akun dan role |

Aturan halaman admin:

- Tiap daftar memakai paginasi 10 data per halaman.
- Hapus data selalu meminta konfirmasi.
- Admin tidak bisa menghapus akunnya sendiri atau menurunkan role-nya sendiri, supaya selalu ada satu admin.
- Prodi yang masih dipakai lahan praktik tidak bisa dihapus. Aplikasi menampilkan alasannya.

## 5. Hak akses

| Modul | Pengunjung | Editor | Admin |
|:--|:--:|:--:|:--:|
| Halaman publik | Lihat | Lihat | Lihat |
| Dasbor | Ke login | Ya | Ya |
| Berita | Ke login | CRUD | CRUD |
| Pengumuman | Ke login | CRUD | CRUD |
| Lahan praktik | Ke login | 403 | CRUD |
| Program studi | Ke login | 403 | CRUD |
| Fasilitas | Ke login | 403 | CRUD |
| Profil kampus | Ke login | 403 | Ubah |
| Pengguna | Ke login | 403 | CRUD |

Pembatasan dilakukan di server lewat middleware `role`. Menyembunyikan menu saja tidak cukup, karena alamat admin tetap bisa diketik langsung.

## 6. Data

```mermaid
erDiagram
    users ||--o{ posts : menulis
    users ||--o{ announcements : menulis
    study_programs ||--o{ practice_site_study_program : memakai
    practice_sites ||--o{ practice_site_study_program : menerima
```

| Tabel | Kolom utama |
|:--|:--|
| `users` | name, email (unik), password, role (`admin` atau `editor`) |
| `study_programs` | name, slug (unik), degree, description |
| `practice_sites` | name, slug (unik), type, city, address, phone, services, photo_path, is_active |
| `practice_site_study_program` | practice_site_id, study_program_id, quota; pasangan kedua id unik |
| `posts` | user_id, title, slug (unik), excerpt, body, cover_path, published_at |
| `announcements` | user_id, title, slug (unik), body, published_at |
| `facilities` | name, description, photo_path |
| `campus_profiles` | hero_title, hero_text, head_name, head_photo_path, welcome, vision, mission |

Ada 7 tabel selain `users`, di atas syarat minimal 4.

**Kenapa ada tabel penghubung?** Satu rumah sakit bisa menerima beberapa prodi, dan satu prodi memakai banyak lahan. Kuotanya juga berbeda untuk tiap prodi, jadi angka kuota disimpan di tabel penghubung, bukan di `practice_sites`.

**Isi awal (seeder):** 4 prodi (S1 Keperawatan, D3 Kebidanan, S1 Farmasi, D4 Teknologi Laboratorium Medis), 12 lahan praktik, 6 berita, 4 pengumuman, 6 fasilitas, 1 profil kampus, 1 admin, dan 1 editor. Kata sandi akun awal dibaca dari `.env`, tidak ditulis di kode.

## 7. Aturan validasi

| Data | Aturan di server |
|:--|:--|
| Nama dan judul | Wajib, paling panjang 150 karakter |
| Slug | Dibuat dari nama atau judul. Kalau sudah dipakai, diberi akhiran angka, misalnya `-2` |
| Jenis lahan | Salah satu dari: rumah sakit, puskesmas, klinik, apotek, laboratorium |
| Prodi pada lahan | Minimal satu, dan harus ada di `study_programs` |
| Kuota | Bilangan bulat 1 sampai 200 untuk tiap prodi yang dipilih |
| Telepon | Boleh kosong, paling panjang 20 karakter |
| Gambar | JPG, PNG, atau WebP, paling besar 2 MB |
| Email pengguna | Format email yang benar dan unik |
| Kata sandi | Minimal 8 karakter |

Pesan kesalahan berbahasa Indonesia dan tampil di bawah kolom yang salah. Isian lain tidak hilang.

## 8. Tampilan

- Rapi pada lebar 360 px dan 1366 px, tanpa geser ke samping. Tabel admin berubah menjadi kartu di layar kecil.
- Kontras teks minimal 4,5:1, semua kolom formulir punya label, dan semua menu bisa dipakai dengan keyboard.
- Warna, huruf, dan komponen mengikuti `docs/prompt-desain.md` dan hasil ekspor di `design/`.

## 9. Teknologi

| Bagian | Pilihan |
|:--|:--|
| Aplikasi | Laravel 13, Blade, Tailwind CSS, Alpine.js |
| Database lokal | MySQL |
| Database online | PostgreSQL di Supabase, Data API nonaktif |
| Gambar online | Supabase Storage, bucket publik `portal` |
| Hosting | Vercel |

Pencarian memakai `whereLike()` supaya huruf besar dan kecil dianggap sama di MySQL maupun PostgreSQL. File `.env`, API key, dan kata sandi tidak pernah masuk Git.

## 10. Di luar cakupan

Pendaftaran mahasiswa baru, pengajuan praktik secara online, peta, komentar, versi bahasa Inggris, dan reset kata sandi lewat email tidak dibuat. Waktunya 5 hari, dan penilaian terbesar ada pada backend serta modul khusus.

## 11. Kriteria selesai

Fungsi:

- [x] Halaman P1 sampai P8 menampilkan data dari database.
- [x] Filter prodi, jenis, kota/kabupaten, dan kata kunci bisa dipakai bersamaan.
- [x] Kuota tiap prodi yang diisi admin tampil di halaman publik.
- [x] Modul A1 sampai A9 berjalan sesuai tabel hak akses.

Pengujian dengan `php artisan test`, semuanya lulus:

- [x] T1: pengunjung yang membuka `/admin` diarahkan ke halaman login.
- [x] T2: editor mendapat 403 di manajemen pengguna.
- [x] T3: editor mendapat 403 di lahan praktik, tetapi bisa membuat berita.
- [x] T4: admin membuat lahan praktik dengan dua prodi, dan kuotanya tersimpan.
- [x] T5: filter prodi hanya menampilkan lahan milik prodi itu.
- [x] T6: lahan nonaktif dan berita yang belum terbit menghasilkan 404.
- [x] T7: dua lahan dengan nama sama mendapat slug berbeda.
- [x] T8: kuota kosong atau di luar 1 sampai 200 ditolak.

Online:

- [x] URL Vercel terbuka tanpa login, dan halaman admin bisa dipakai di sana.
- [x] Database berjalan di PostgreSQL Supabase dengan Data API nonaktif.
- [x] Gambar yang diunggah dari admin tersimpan di Supabase Storage dan tetap tampil setelah deploy ulang.
- [x] Repositori GitHub tidak memuat `.env`, API key, atau kata sandi.

Tampilan:

- [x] Tangkapan layar semua halaman publik pada lebar 360 px dan 1366 px tersimpan di `docs/screenshots/`.

## 12. Jadwal

| Tanggal | Target |
|:--|:--|
| 24 Des | PRD, AGENTS.md, prompt desain |
| 25 Des | Desain dan revisi di Stitch, ekspor ke `design/`, proyek Laravel |
| 26 Des | Halaman publik, migration, login, role |
| 27 Des | CRUD admin, modul lahan praktik, test |
| 28 Des | Supabase, Vercel, laporan, video |
| 29 Des | Pemeriksaan akhir dan pengumpulan |
