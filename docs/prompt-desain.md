# Prompt desain Google Stitch

Prompt ini diturunkan dari `docs/PRD.md` versi 1.0. Nama proyek di Stitch: `Portal STIKES Bina Meratus C030325073`, jenis perangkat **Web (Desktop)**.

Cara pakai: kirim Prompt 1 dulu karena berisi gaya dasar. Setelah hasilnya sesuai, kirim Prompt 2 sampai 6 satu per satu di proyek yang sama. Kalau ada prompt yang diubah saat dipakai, perbarui isinya di sini supaya bukti sama dengan kenyataan.

## Gaya dasar

| Nama | Nilai | Pemakaian | Kontras |
|:--|:--|:--|:--|
| Hijau tua | `#12504A` | Header, footer, tombol sekunder, judul kartu | 9,24 dengan putih |
| Bata | `#B8431F` | Tombol utama dan tautan | 5,44 dengan putih |
| Kuning | `#F2B84B` | Penanda kuota, tidak untuk teks di latar putih | 8,33 dengan teks gelap |
| Hijau muda | `#E3F0EC` | Label prodi | 7,90 dengan hijau tua |
| Latar | `#F5F8F7` | Latar halaman | 13,95 dengan teks gelap |
| Teks | `#1B2A28` | Teks utama | |
| Teks redup | `#5A6B68` | Keterangan | 5,26 di atas latar |

Judul memakai Source Serif 4, sedangkan isi dan tombol memakai Source Sans 3. Sudut 8 px, garis tepi tipis, tanpa bayangan besar dan tanpa gradasi.

## Prompt 1: Beranda

```text
Desain halaman beranda website desktop untuk "STIKES Bina Meratus", sekolah tinggi kesehatan di Kalimantan Selatan. Semua teks berbahasa Indonesia.

Pengguna: mahasiswa kesehatan yang mencari tempat praktik klinik, serta calon mahasiswa dan orang tua.
Tujuan utama: pengunjung menemukan lahan praktik untuk prodinya langsung dari bagian atas halaman.

Susunan dari atas ke bawah:
1. Header putih: logo teks di kiri, menu Beranda, Profil, Program Studi, Lahan Praktik, Berita, Pengumuman, Fasilitas.
2. Hero dua kolom berlatar hijau tua. Kiri: judul "Belajar di kampus, terampil di lahan praktik", satu kalimat penjelas, lalu kotak pencari putih berisi pilihan "Program studi", pilihan "Jenis lahan", dan tombol "Cari lahan praktik". Kanan: foto mahasiswa keperawatan berlatih di laboratorium.
3. Sambutan ketua: foto di kiri, tiga kalimat sambutan dan nama di kanan.
4. Program studi: empat baris mendatar, bukan kartu. Isi: S1 Keperawatan, D3 Kebidanan, S1 Farmasi, D4 Teknologi Laboratorium Medis. Tiap baris menampilkan jenjang, nama, jumlah lahan praktik, dan tautan.
5. Berita dan pengumuman berdampingan: satu berita besar dan dua berita kecil di kiri, tiga pengumuman dengan tanggal di kanan.
6. Fasilitas: tiga foto berukuran berbeda dengan nama fasilitas.
7. Footer hijau tua: alamat, kontak, menu, dan kalimat "Situs tugas kuliah. Kampus dan seluruh datanya fiktif."

Gaya: tenang, jelas, dan terpercaya seperti papan informasi rumah sakit yang rapi. Hijau tua #12504A, bata #B8431F untuk tombol utama, kuning #F2B84B hanya untuk penanda kuota, latar #F5F8F7, teks #1B2A28. Judul Source Serif 4, isi Source Sans 3. Sudut 8 px, garis tepi tipis.
Batasan: kontras teks minimal 4,5:1, tanpa gradasi, tanpa bayangan besar, tanpa angka statistik karangan, tanpa logo rumah sakit sungguhan.
```

## Prompt 2: Daftar lahan praktik

```text
Buat halaman "Lahan Praktik Klinik" dengan header, footer, warna, dan huruf yang sama dengan beranda.

Susunan:
1. Judul halaman dan satu kalimat penjelas.
2. Baris filter: kata kunci, program studi, jenis lahan (rumah sakit, puskesmas, klinik, apotek, laboratorium), kota/kabupaten, tombol "Terapkan", dan tautan "Hapus filter".
3. Keterangan jumlah hasil, misalnya "12 lahan praktik ditemukan".
4. Grid tiga kolom berisi sembilan kartu. Tiap kartu: foto, jenis lahan, nama, kota/kabupaten, lalu label prodi dengan kuotanya, misalnya "S1 Keperawatan · 24".
5. Paginasi.

Tampilkan juga keadaan kosong: pesan "Belum ada lahan praktik yang cocok" dan tombol "Hapus filter".
Pakai nama fiktif, misalnya "RS Contoh Meratus" dan "Puskesmas Contoh Sungai Hijau".
```

## Prompt 3: Detail lahan praktik

```text
Buat halaman detail satu lahan praktik dengan gaya yang sama.

Susunan:
1. Jejak halaman: Beranda / Lahan Praktik / nama lahan.
2. Nama lahan, jenis, dan kota/kabupaten, lalu foto lebar.
3. Dua kolom. Kiri: deskripsi layanan dan tabel "Kuota per program studi" dengan kolom Program studi dan Kuota mahasiswa. Kanan: kotak kontak berisi alamat dan telepon.
4. Bagian "Lahan praktik lain" berisi tiga kartu.

Tabel kuota adalah bagian terpenting, jadi harus terlihat tanpa menggulir jauh.
```

## Prompt 4: Detail program studi

```text
Buat halaman detail program studi "S1 Keperawatan" dengan gaya yang sama.

Susunan:
1. Jejak halaman, jenjang, dan nama prodi.
2. Deskripsi prodi dalam satu kolom yang nyaman dibaca, sekitar 65 karakter per baris.
3. Bagian "Tempat praktik mahasiswa" berupa daftar baris: nama lahan, jenis, kota/kabupaten, kuota, dan tautan detail.
4. Daftar prodi lain di bagian bawah.
```

## Prompt 5: Admin, daftar lahan praktik

```text
Buat halaman admin "Lahan Praktik" untuk staf akademik, dengan warna dan huruf yang sama tetapi lebih padat.

Susunan:
1. Menu samping: Dasbor, Berita, Pengumuman, Lahan Praktik, Program Studi, Fasilitas, Profil Kampus, Pengguna. Nama pengguna, role, dan tombol keluar di bawah.
2. Judul halaman, kolom pencarian, dan tombol "Tambah lahan".
3. Tabel 10 baris: nama, jenis, kota/kabupaten, prodi dan kuota, status aktif atau nonaktif, tombol Ubah dan Hapus.
4. Paginasi.

Tampilkan juga jendela konfirmasi hapus yang menyebut nama lahan.
```

## Prompt 6: Admin, formulir lahan praktik

```text
Buat halaman admin "Tambah lahan praktik" dengan gaya admin yang sama.

Isian satu kolom: nama, jenis lahan, kota/kabupaten, alamat, telepon, layanan, foto, dan status aktif.
Bagian "Program studi dan kuota": empat baris berisi kotak centang nama prodi dan kolom angka kuota. Kolom kuota hanya aktif kalau prodinya dicentang.
Label selalu tampil di atas kolom. Tampilkan contoh pesan kesalahan di bawah kolom kuota: "Kuota harus antara 1 dan 200."
Tombol "Simpan" dan "Batal" di bawah.
```

## Daftar revisi

Soal meminta minimal dua revisi. Tabel ini berisi masalah yang ditemukan dengan merender tiap layar di lebar 360 px dan 1366 px.

| No | Tanggal | Halaman | Masalah yang terlihat | Prompt revisi | Tangkapan layar |
|:--|:--|:--|:--|:--|:--|
| 1 | 24-12-2026 | Admin: daftar dan formulir lahan praktik | Di lebar 360 px isi halaman selebar 590 px dan 502 px, jadi harus digeser ke samping karena menu samping tetap tampil | Sembunyikan menu samping di bawah 1024 px dan ganti dengan bilah atas bertombol "Menu"; tabel menjadi kartu di bawah 768 px; formulir selebar layar | Sebelum: `docs/screenshots/stitch/sebelum-revisi/`. Sesudah: `docs/screenshots/stitch/`, lebar isi 360 px |
| 2 | 24-12-2026 | Empat layar publik | Tujuh menu memakan tiga baris di HP; foto RS Contoh Meratus memuat papan nama rumah sakit lain; tiga kartu lahan tanpa foto | Satu tombol "Menu" di bawah 1024 px; foto gedung tanpa tulisan; isi tiga foto kosong | Sebelum dan sesudah di folder yang sama |

Yang belum beres setelah revisi 2: tiga foto kartu di ekspor HTML masih kosong karena alamatnya sementara di server Google. Di aplikasi, foto diambil dari Supabase Storage, jadi masalah ini tidak terbawa.

Yang diperiksa pada tiap hasil:

1. Pencari lahan praktik terlihat tanpa menggulir.
2. Warna dan huruf sama dengan tabel gaya dasar.
3. Kuota selalu tampil bersama nama prodi.
4. Tidak ada fitur di luar PRD, angka karangan, atau nama instansi sungguhan.
5. Susunannya masih masuk akal kalau dilipat ke lebar 360 px.
