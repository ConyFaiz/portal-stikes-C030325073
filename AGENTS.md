# AGENTS.md: Portal STIKES Bina Meratus

## 1. Tujuan dan audiens

File ini untuk agen AI (OpenCode, Antigravity, Claude) yang menulis kode di repositori ini. Hasilnya portal kampus Laravel 13 sesuai `docs/PRD.md`, dengan kode yang bisa dijelaskan baris per baris oleh pemiliknya, mahasiswa semester 3, saat demo.

Baca `docs/PRD.md` sebelum mengubah apa pun. Untuk tampilan, baca juga `docs/prompt-desain.md` dan isi `design/`.

## 2. Aturan dan alasannya

| Aturan | Alasan |
|:--|:--|
| Pakai Laravel 13, Blade, Tailwind CSS, dan Alpine.js saja | Stack ini diwajibkan soal |
| Validasi ditulis di Form Request | Controller tetap pendek, dan aturan mudah ditunjukkan saat demo |
| Role diperiksa middleware `role` di `routes/web.php` | Semua hak akses terlihat di satu berkas |
| Kode harus jalan di MySQL dan PostgreSQL; pencarian memakai `whereLike()` | Lokal memakai MySQL, online memakai PostgreSQL yang membedakan huruf besar dan kecil |
| Gambar disimpan lewat `Storage::disk(config('filesystems.media'))` | Lokal memakai disk `public`, online memakai Supabase, tanpa mengubah kode |
| Session dan cache memakai database | Berkas lokal di Vercel hilang saat container berganti |
| Relasi yang tampil di daftar dimuat dengan `with()` | Mencegah satu query tambahan untuk tiap baris |
| Nama tabel, kolom, dan class berbahasa Inggris; teks di layar berbahasa Indonesia | Mengikuti nama tabel dari soal dan kebutuhan pengguna |

## 3. Prioritas saat dua pilihan sama benarnya

1. `docs/PRD.md` mengalahkan ide baru. Kalau PRD kurang jelas, tanya pemilik.
2. Keamanan mengalahkan kemudahan.
3. Kode yang mudah dijelaskan mengalahkan kode yang singkat atau canggih.
4. Fitur bawaan Laravel mengalahkan paket tambahan.
5. Desain di `design/` mengalahkan selera agen, kecuali kalau desain itu melanggar bagian 8 PRD.

## 4. Larangan dan penggantinya

| Jangan | Ganti dengan |
|:--|:--|
| Menulis kata sandi, API key, atau isi `.env` di kode, log, dokumen, atau commit | Nama variabel di `.env.example` dengan nilai kosong |
| Memasang Livewire, Inertia, React, Filament, atau paket role | Blade, Alpine.js, dan middleware `role` buatan sendiri |
| Mengubah migration yang sudah dijalankan di Supabase | Migration baru |
| Menghapus atau melonggarkan test supaya lulus | Cari penyebab gagalnya, lalu perbaiki kodenya |
| Menampilkan isi berita dengan `{!! !!}` | `{!! nl2br(e($post->body)) !!}`, supaya skrip dari pengguna tidak dijalankan |
| Memakai nama rumah sakit, puskesmas, atau orang sungguhan | Nama fiktif, karena kerja samanya tidak nyata |
| Mengulang perintah gagal tanpa perubahan | Baca pesan galatnya, sebutkan penyebabnya, baru coba perbaikan |

## 5. Format

- **Kode:** satu method controller paling panjang 25 baris. Komentar paling panjang satu kalimat dan menjelaskan alasan, bukan mengulang isi kode.
- **Tampilan:** potongan yang dipakai dua kali atau lebih menjadi komponen di `resources/views/components/`.
- **Commit:** satu fitur per commit, satu kalimat bahasa Indonesia, misalnya `Tambah filter prodi di lahan praktik`.
- **Laporan agen:** paling banyak 5 kalimat, berisi berkas yang berubah, hasil test, dan hal yang belum selesai.
- **Prompt:** prompt yang dipakai pemilik disimpan apa adanya di `docs/`, karena menjadi bukti penilaian.

## 6. Checklist selesai

Sebuah tugas selesai kalau semua ini terpenuhi:

- [ ] `php artisan test` lulus semua.
- [ ] `php artisan migrate:fresh --seed` berhasil di database lokal. Jangan jalankan perintah ini ke Supabase karena menghapus semua data.
- [ ] `npm run build` berhasil.
- [ ] Halaman yang diubah rapi pada lebar 360 px dan 1366 px.
- [ ] Route admin baru punya middleware `auth` dan `role`, serta test untuk pengguna yang ditolak.
- [ ] `git status` tidak menampilkan `.env` atau berkas rahasia lain.
