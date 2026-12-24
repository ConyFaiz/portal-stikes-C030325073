# Prompt backend untuk OpenCode

Prompt ini diturunkan dari `docs/PRD.md` versi 1.0. Dikirim berurutan dengan `opencode run`, satu prompt satu sesi. Setelah tiap prompt, hasilnya diperiksa dan kesalahan agen dicatat di bagian akhir.

## Prompt B1: Database dan model

```text
Baca AGENTS.md dan docs/PRD.md bagian 5, 6, dan 7. Kerjakan database dan model saja. Jangan membuat controller, route, atau tampilan.

1. Buat satu migration untuk menambah kolom role (string, 20 karakter, default "editor") ke tabel users, lalu satu migration untuk tiap tabel: study_programs, practice_sites, practice_site_study_program, posts, announcements, facilities, campus_profiles. Kolomnya persis seperti PRD bagian 6. Semua kolom *_path, phone, excerpt, dan published_at boleh kosong. Teks panjang memakai text.
2. Foreign key di practice_site_study_program: cascadeOnDelete untuk practice_site_id, restrictOnDelete untuk study_program_id. Pasangan kedua id unik. user_id di posts dan announcements memakai restrictOnDelete.
3. Buat model dengan $fillable, casts, dan relasi: StudyProgram, PracticeSite, Post, Announcement, Facility, CampusProfile. Relasi PracticeSite dan StudyProgram adalah belongsToMany dengan withPivot("quota").
4. PracticeSite punya konstanta TYPES berisi pasangan kunci dan label: rumah-sakit, puskesmas, klinik, apotek, laboratorium. Punya scope active(). Post dan Announcement punya scope published() untuk published_at yang tidak kosong dan sudah lewat.
5. Buat trait App\Models\Concerns\HasUniqueSlug: saat data dibuat, slug diambil dari kolom name atau title. Kalau sudah dipakai, tambahkan -2, -3, dan seterusnya. Slug tidak berubah saat data diedit. getRouteKeyName() tetap id supaya halaman admin memakai id.
6. User punya method isAdmin().

Terakhir jalankan php artisan migrate:fresh dan laporkan hasilnya.
```

## Prompt B2: Login, role, dan CRUD admin

```text
Baca AGENTS.md dan docs/PRD.md bagian 4, 5, dan 7. Model sudah ada, jangan diubah kecuali ada kesalahan.

1. Middleware RoleMiddleware dengan alias "role" di bootstrap/app.php: menolak dengan abort(403) kalau role pengguna tidak ada di parameter.
2. AuthController untuk login dan logout. POST /login memakai throttle:5,1. Tamu yang membuka /admin diarahkan ke /login.
3. Semua route admin memakai prefix admin, nama admin., dan middleware auth. Berita dan pengumuman untuk role:admin,editor. Modul lain untuk role:admin.
4. Controller di App\Http\Controllers\Admin: DashboardController, PostController, AnnouncementController, PracticeSiteController, StudyProgramController, FacilityController, CampusProfileController, UserController. Resource controller tanpa method show, paginasi 10.
5. Satu Form Request untuk tiap modul di App\Http\Requests, dengan aturan dari PRD bagian 7 dan pesan berbahasa Indonesia.
6. PracticeSiteController menyimpan prodi dan kuota dengan sync(). Input formulir berbentuk programs[id][selected] dan programs[id][quota]. Prodi yang tidak dicentang tidak diperiksa kuotanya. Minimal satu prodi harus dicentang.
7. Gambar disimpan lewat Storage::disk(config("filesystems.media")). Saat gambar diganti atau data dihapus, berkas lama ikut dihapus.
8. Prodi yang masih dipakai tidak bisa dihapus dan menampilkan pesan. Admin tidak bisa menghapus akunnya sendiri atau menurunkan role-nya sendiri. Pengguna yang masih punya berita atau pengumuman tidak bisa dihapus.
9. Tampilan admin sederhana dengan Blade dan Tailwind di resources/views/admin, memakai komponen Blade untuk layout, input, dan tombol. Konfirmasi hapus memakai Alpine.js.

Terakhir jalankan php artisan route:list dan npm run build, lalu laporkan hasilnya.
```

## Prompt B3: Seeder dan test

```text
Baca AGENTS.md dan docs/PRD.md bagian 6 dan 11.

1. Buat seeder sesuai "Isi awal" di PRD bagian 6. Semua nama lahan, orang, dan alamat fiktif dan memakai kata "Contoh" pada nama lahan. Kata sandi akun awal dibaca lewat config("portal.admin_password") dan config("portal.editor_password"). Seeder berhenti dengan pesan jelas kalau nilainya kosong.
2. Buat feature test T1 sampai T8 persis seperti PRD bagian 11, satu method untuk tiap nomor, dengan nama method yang menyebut nomornya.
3. Test memakai database portal_stikes_test di MySQL, diatur di phpunit.xml, supaya data lokal tidak terhapus.

4. Foto contoh sudah ada di database/seeders/images (hero, ketua, diskusi, lab-keperawatan, lab-farmasi, perpustakaan, rumah-sakit, puskesmas, klinik, apotek, laboratorium, rawat-inap, semuanya .jpg). Seeder menyalinnya ke disk config('filesystems.media') di folder "contoh", lalu mengisi kolom foto lahan praktik, sampul berita, foto fasilitas, dan foto ketua dengan path itu. Satu foto boleh dipakai beberapa data. Seeder boleh dijalankan ulang tanpa membuat data ganda.
5. Pengaman hapus mengirim pesan lewat with('error'), jadi test memeriksanya dengan assertSessionHas('error').

Terakhir jalankan php artisan test dan laporkan hasilnya apa adanya. Kalau ada yang gagal, cari penyebabnya dulu.
```

## Kesalahan agen dan perbaikannya

| No | Prompt | Yang salah | Cara ketahuan | Perbaikan |
|:--|:--|:--|:--|:--|
| 1 | B1 | Sesi berhenti sebelum model dibuat | Log berhenti di batas 20 permintaan per hari Gemini gratis | Dilanjutkan dengan prompt B1-lanjutan memakai model `opencode/big-pickle` |
| 2 | B1 | Judul yang hanya berisi simbol menghasilkan slug kosong | Membaca trait `HasUniqueSlug` | Ditambah nama cadangan `tanpa-judul` |
| 3 | B2 | Satu uji sementara gagal: `Session is missing expected key [errors]` | Membandingkan uji dengan controller: pengaman hapus mengirim pesan lewat `with('error')`, bukan `withErrors()` | Controller sudah benar; uji resmi di B3 memakai `assertSessionHas('error')` |
| 4 | B3 | T5 hanya menguji query di model, dan T6 lulus karena halaman publik memang belum ada | Membaca isi `PrdTest.php`, bukan hanya hasil "passed" | Setelah F2, T5 membuka `/lahan-praktik?prodi=...` dan T6 juga memastikan data yang aktif menghasilkan 200 |
| 5 | B3 | Data contoh kaku ("Kota Meratus Contoh") dan ada slug salah ketik `seyeleksi` | Membaca seeder | Kota diganti kabupaten/kota di Kalimantan Selatan, teks dirapikan, nama lahan tetap fiktif |
