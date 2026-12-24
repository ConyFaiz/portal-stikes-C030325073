<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\CampusProfile;
use App\Models\Facility;
use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $adminPassword = config('portal.admin_password');
        $editorPassword = config('portal.editor_password');

        if (blank($adminPassword) || blank($editorPassword)) {
            throw new RuntimeException('Isi ADMIN_PASSWORD dan EDITOR_PASSWORD di .env sebelum menjalankan seeder.');
        }

        $images = $this->copyImages();
        $users = $this->seedUsers($adminPassword, $editorPassword);
        $programs = $this->seedStudyPrograms();

        $this->seedPracticeSites($programs, $images);
        $this->seedPosts($users, $images);
        $this->seedAnnouncements($users);
        $this->seedFacilities($images);
        $this->seedCampusProfile($images);
    }

    private function copyImages(): array
    {
        $disk = Storage::disk(config('filesystems.media'));
        $names = [
            'hero', 'ketua', 'diskusi', 'lab-keperawatan', 'lab-farmasi',
            'perpustakaan', 'rumah-sakit', 'puskesmas', 'klinik', 'apotek',
            'laboratorium', 'rawat-inap',
        ];
        $paths = [];

        foreach ($names as $name) {
            $source = __DIR__.'/images/'.$name.'.jpg';
            $path = 'contoh/'.$name.'.jpg';

            if (! is_file($source)) {
                throw new RuntimeException("Foto contoh tidak ditemukan: {$source}");
            }

            // Foto yang sudah ada tidak disalin ulang supaya seeder aman dijalankan berkali-kali.
            if (! $disk->exists($path) && $disk->put($path, file_get_contents($source)) === false) {
                throw new RuntimeException("Gagal menyalin foto contoh ke disk media: {$path}");
            }

            $paths[$name] = $path;
        }

        return $paths;
    }

    private function seedUsers(string $adminPassword, string $editorPassword): array
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@contoh.bina-meratus.test'],
            [
                'name' => 'Nadia Kusuma',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@contoh.bina-meratus.test'],
            [
                'name' => 'Fajar Setiawan',
                'password' => Hash::make($editorPassword),
                'role' => 'editor',
            ]
        );

        return ['admin' => $admin, 'editor' => $editor];
    }

    private function seedStudyPrograms(): array
    {
        $rows = [
            's1-keperawatan' => [
                'name' => 'S1 Keperawatan',
                'degree' => 'S1',
                'description' => 'Mendidik perawat yang mampu memberikan asuhan keperawatan berbasis bukti di berbagai tingkat pelayanan kesehatan.',
            ],
            'd3-kebidanan' => [
                'name' => 'D3 Kebidanan',
                'degree' => 'D3',
                'description' => 'Mendidik bidan terampil untuk pelayanan ibu, anak, dan kesehatan reproduksi di fasilitas primer maupun rujukan.',
            ],
            's1-farmasi' => [
                'name' => 'S1 Farmasi',
                'degree' => 'S1',
                'description' => 'Mendidik apoteker yang mengelola obat, pelayanan resep, dan konseling penggunaan obat secara aman.',
            ],
            'd4-teknologi-laboratorium-medis' => [
                'name' => 'D4 Teknologi Laboratorium Medis',
                'degree' => 'D4',
                'description' => 'Mendidik analis laboratorium yang kompeten melakukan pemeriksaan klinik dan pengendalian mutu hasil uji.',
            ],
        ];
        $programs = [];

        foreach ($rows as $slug => $row) {
            $programs[$slug] = StudyProgram::updateOrCreate(['slug' => $slug], $row);
        }

        return $programs;
    }

    private function seedPracticeSites(array $programs, array $images): void
    {
        $rows = [
            [
                'slug' => 'rumah-sakit-contoh-bina-meratus',
                'name' => 'Rumah Sakit Contoh Bina Meratus',
                'type' => 'rumah-sakit',
                'city' => 'Banjarbaru',
                'address' => 'Jalan Contoh Meratus Nomor 10',
                'phone' => '0511-0001001',
                'services' => 'Pelayanan rawat jalan, rawat inap, keperawatan, farmasi, dan laboratorium klinik.',
                'photo' => 'rumah-sakit',
                'programs' => ['s1-keperawatan' => 12, 's1-farmasi' => 6, 'd4-teknologi-laboratorium-medis' => 4],
            ],
            [
                'slug' => 'rumah-sakit-contoh-harapan',
                'name' => 'Rumah Sakit Contoh Harapan',
                'type' => 'rumah-sakit',
                'city' => 'Banjarmasin',
                'address' => 'Jalan Contoh Pantai Nomor 21',
                'phone' => '0511-0001002',
                'services' => 'Pelayanan gawat darurat, kebidanan, dan rawat inap.',
                'photo' => 'rawat-inap',
                'programs' => ['s1-keperawatan' => 10, 'd3-kebidanan' => 8],
            ],
            [
                'slug' => 'puskesmas-contoh-sungai-jernih',
                'name' => 'Puskesmas Contoh Sungai Jernih',
                'type' => 'puskesmas',
                'city' => 'Kabupaten Banjar',
                'address' => 'Jalan Contoh Sungai Nomor 7',
                'phone' => '0511-0002001',
                'services' => 'Pelayanan kesehatan masyarakat, imunisasi, dan kunjungan rumah.',
                'photo' => 'puskesmas',
                'programs' => ['s1-keperawatan' => 8, 'd3-kebidanan' => 6],
            ],
            [
                'slug' => 'puskesmas-contoh-bukit-teduh',
                'name' => 'Puskesmas Contoh Bukit Teduh',
                'type' => 'puskesmas',
                'city' => 'Tanah Laut',
                'address' => 'Jalan Contoh Bukit Nomor 14',
                'phone' => '0511-0002002',
                'services' => 'Pelayanan ibu dan anak, gizi, serta obat generik.',
                'photo' => 'puskesmas',
                'programs' => ['d3-kebidanan' => 5, 's1-farmasi' => 3],
            ],
            [
                'slug' => 'puskesmas-contoh-tepian-raya',
                'name' => 'Puskesmas Contoh Tepian Raya',
                'type' => 'puskesmas',
                'city' => 'Banjarbaru',
                'address' => 'Jalan Contoh Tepian Nomor 3',
                'phone' => '0511-0002003',
                'services' => 'Pelayanan promotif, preventif, dan laboratorium sederhana.',
                'photo' => 'puskesmas',
                'programs' => ['s1-keperawatan' => 5, 'd4-teknologi-laboratorium-medis' => 3],
            ],
            [
                'slug' => 'klinik-contoh-sehat-bersama',
                'name' => 'Klinik Contoh Sehat Bersama',
                'type' => 'klinik',
                'city' => 'Banjarbaru',
                'address' => 'Jalan Contoh Sehat Nomor 18',
                'phone' => '0511-0003001',
                'services' => 'Pemeriksaan umum, tindakan keperawatan, dan penyerahan obat.',
                'photo' => 'klinik',
                'programs' => ['s1-keperawatan' => 4, 's1-farmasi' => 4],
            ],
            [
                'slug' => 'klinik-contoh-ibu-dan-anak',
                'name' => 'Klinik Contoh Ibu dan Anak',
                'type' => 'klinik',
                'city' => 'Banjarmasin',
                'address' => 'Jalan Contoh Melati Nomor 9',
                'phone' => '0511-0003002',
                'services' => 'Pelayanan antenatal, persalinan normal, dan konseling laktasi.',
                'photo' => 'klinik',
                'programs' => ['d3-kebidanan' => 6],
            ],
            [
                'slug' => 'klinik-contoh-praktik-keluarga',
                'name' => 'Klinik Contoh Praktik Keluarga',
                'type' => 'klinik',
                'city' => 'Kabupaten Banjar',
                'address' => 'Jalan Contoh Keluarga Nomor 5',
                'phone' => '0511-0003003',
                'services' => 'Pelayanan keluarga, skrining kesehatan, dan edukasi pasien.',
                'photo' => 'klinik',
                'programs' => ['s1-keperawatan' => 3, 'd3-kebidanan' => 3],
            ],
            [
                'slug' => 'apotek-contoh-obat-sejahtera',
                'name' => 'Apotek Contoh Obat Sejahtera',
                'type' => 'apotek',
                'city' => 'Banjarbaru',
                'address' => 'Jalan Contoh Sejahtera Nomor 12',
                'phone' => '0511-0004001',
                'services' => 'Pelayanan resep, konseling obat, dan pengelolaan persediaan.',
                'photo' => 'apotek',
                'programs' => ['s1-farmasi' => 6],
            ],
            [
                'slug' => 'apotek-contoh-bina-farma',
                'name' => 'Apotek Contoh Bina Farma',
                'type' => 'apotek',
                'city' => 'Tanah Laut',
                'address' => 'Jalan Contoh Farma Nomor 4',
                'phone' => '0511-0004002',
                'services' => 'Pelayanan resep, racikan, dan pengecekan interaksi obat.',
                'photo' => 'apotek',
                'programs' => ['s1-farmasi' => 5, 'd4-teknologi-laboratorium-medis' => 2],
            ],
            [
                'slug' => 'laboratorium-contoh-diagnostik-meratus',
                'name' => 'Laboratorium Contoh Diagnostik Meratus',
                'type' => 'laboratorium',
                'city' => 'Banjarbaru',
                'address' => 'Jalan Contoh Diagnostik Nomor 25',
                'phone' => '0511-0005001',
                'services' => 'Pemeriksaan hematologi, kimia klinik, dan mikrobiologi.',
                'photo' => 'laboratorium',
                'programs' => ['d4-teknologi-laboratorium-medis' => 8, 's1-farmasi' => 3],
            ],
            [
                'slug' => 'laboratorium-contoh-kesehatan-masyarakat',
                'name' => 'Laboratorium Contoh Kesehatan Masyarakat',
                'type' => 'laboratorium',
                'city' => 'Banjarmasin',
                'address' => 'Jalan Contoh Laboratorium Nomor 16',
                'phone' => '0511-0005002',
                'services' => 'Pemeriksaan air, makanan, dan surveilans penyakit menular.',
                'photo' => 'laboratorium',
                'programs' => ['d4-teknologi-laboratorium-medis' => 6],
            ],
        ];

        foreach ($rows as $row) {
            $programQuotas = $row['programs'];
            $photoPath = $images[$row['photo']];
            unset($row['programs'], $row['photo']);

            $site = PracticeSite::updateOrCreate(
                ['slug' => $row['slug']],
                [...$row, 'photo_path' => $photoPath, 'is_active' => true]
            );

            $sync = [];
            foreach ($programQuotas as $slug => $quota) {
                $sync[$programs[$slug]->id] = ['quota' => $quota];
            }
            $site->studyPrograms()->sync($sync);
        }
    }

    private function seedPosts(array $users, array $images): void
    {
        $rows = [
            [
                'slug' => 'pendaftaran-praktik-klinik-2026',
                'title' => 'Pendaftaran Praktik Klinik Mahasiswa Tahun 2026',
                'excerpt' => 'Mahasiswa dapat memilih lahan praktik sesuai program studi melalui portal kampus.',
                'body' => "Pendaftaran praktik klinik untuk mahasiswa dibuka melalui portal kampus.\n\nKoordinator prodi mengimbau mahasiswa memeriksa kuota tiap prodi sebelum mengajukan pilihan lahan praktik.",
                'cover' => 'rumah-sakit',
                'author' => 'editor',
                'days_ago' => 2,
            ],
            [
                'slug' => 'kunjungan-lahan-praktik',
                'title' => 'Tim Akademik Mengunjungi Lahan Praktik',
                'excerpt' => 'Kunjungan bertujuan menyelaraskan kapasitas kuota dengan layanan di tiap lokasi.',
                'body' => "Tim akademik mengunjungi beberapa lahan praktik mitra untuk memastikan kesiapan pembimbingan.\n\nHasil kunjungan menjadi acuan pembaruan data kuota di halaman lahan praktik.",
                'cover' => 'diskusi',
                'author' => 'admin',
                'days_ago' => 5,
            ],
            [
                'slug' => 'pelatihan-asuhan-keperawatan',
                'title' => 'Pelatihan Asuhan Keperawatan di Laboratorium',
                'excerpt' => 'Mahasiswa S1 Keperawatan berlatih keterampilan klinik sebelum terjun ke rumah sakit.',
                'body' => "Laboratorium keperawatan mengadakan pelatihan asuhan pasien menggunakan simulasi kasus.\n\nKegiatan ini dibimbing oleh dosen dan berlangsung selama dua hari.",
                'cover' => 'lab-keperawatan',
                'author' => 'editor',
                'days_ago' => 9,
            ],
            [
                'slug' => 'lokakarya-konseling-obat',
                'title' => 'Lokakarya Pelayanan Farmasi dan Konseling Obat',
                'excerpt' => 'Mahasiswa farmasi berlatih komunikasi konseling bersama apotek mitra.',
                'body' => "Lokakarya konseling obat diikuti mahasiswa S1 Farmasi dan staf apotek mitra.\n\nPeserta berlatih menyampaikan informasi penggunaan obat dengan bahasa yang mudah dipahami pasien.",
                'cover' => 'lab-farmasi',
                'author' => 'editor',
                'days_ago' => 13,
            ],
            [
                'slug' => 'perpustakaan-tambah-koleksi',
                'title' => 'Perpustakaan Menambah Koleksi Buku Kesehatan',
                'excerpt' => 'Koleksi baru mendukung pembelajaran mahasiswa dan penyusunan laporan praktik.',
                'body' => "Perpustakaan menambah koleksi buku bidang keperawatan, kebidanan, farmasi, dan laboratorium medis.\n\nMahasiswa dapat meminjam buku tersebut untuk kebutuhan belajar dan laporan praktik.",
                'cover' => 'perpustakaan',
                'author' => 'admin',
                'days_ago' => 18,
            ],
            [
                'slug' => 'seleksi-pembimbing-klinik',
                'title' => 'Seleksi Pembimbing Klinik di Rumah Sakit Mitra',
                'excerpt' => 'Pembimbing klinik dipilih untuk mendampingi mahasiswa selama masa praktik.',
                'body' => "Rumah sakit mitra dan tim akademik bersama menetapkan daftar pembimbing klinik untuk semester ini.\n\nPembimbing bertugas memantau pelaksanaan praktik sekaligus menilai kompetensi mahasiswa.",
                'cover' => 'rawat-inap',
                'author' => 'editor',
                'days_ago' => 24,
            ],
        ];

        foreach ($rows as $row) {
            Post::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'user_id' => $users[$row['author']]->id,
                    'title' => $row['title'],
                    'excerpt' => $row['excerpt'],
                    'body' => $row['body'],
                    'cover_path' => $images[$row['cover']],
                    'published_at' => now()->subDays($row['days_ago']),
                ]
            );
        }
    }

    private function seedAnnouncements(array $users): void
    {
        $rows = [
            [
                'slug' => 'jadwal-praktik-klinik',
                'title' => 'Jadwal Praktik Klinik Semester Genap',
                'body' => "Praktik klinik semester genap dimulai 1 Februari 2027.\n\nMahasiswa wajib memeriksa kuota lahan praktik sebelum mendaftar.",
                'author' => 'admin',
                'days_ago' => 1,
            ],
            [
                'slug' => 'pembaruan-kuota-lahan',
                'title' => 'Pembaruan Kuota Lahan Praktik Mitra',
                'body' => 'Data kuota tiap prodi pada lahan praktik mitra telah diperbarui berdasarkan kesepakatan terbaru.',
                'author' => 'admin',
                'days_ago' => 6,
            ],
            [
                'slug' => 'pengumpulan-laporan-praktik',
                'title' => 'Pengumpulan Laporan Praktik Mahasiswa',
                'body' => 'Laporan praktik dikumpulkan melalui koordinator prodi paling lambat sesuai kalender akademik.',
                'author' => 'editor',
                'days_ago' => 11,
            ],
            [
                'slug' => 'sosialisasi-pemilihan-lahan',
                'title' => 'Rapat Sosialisasi Pemilihan Lahan Praktik',
                'body' => 'Rapat sosialisasi membahas tata cara memilih lahan praktik, kuota, dan kewajiban mahasiswa selama praktik.',
                'author' => 'editor',
                'days_ago' => 16,
            ],
        ];

        foreach ($rows as $row) {
            Announcement::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'user_id' => $users[$row['author']]->id,
                    'title' => $row['title'],
                    'body' => $row['body'],
                    'published_at' => now()->subDays($row['days_ago']),
                ]
            );
        }
    }

    private function seedFacilities(array $images): void
    {
        $rows = [
            ['name' => 'Laboratorium Keperawatan', 'description' => 'Ruang simulasi asuhan keperawatan dengan tempat tidur dan peralatan klinik.', 'photo' => 'lab-keperawatan'],
            ['name' => 'Laboratorium Farmasi', 'description' => 'Ruang praktik racikan obat, penimbangan bahan, dan konseling farmasi.', 'photo' => 'lab-farmasi'],
            ['name' => 'Perpustakaan', 'description' => 'Koleksi buku teks, jurnal kesehatan, dan ruang belajar mahasiswa.', 'photo' => 'perpustakaan'],
            ['name' => 'Ruang Diskusi', 'description' => 'Ruang untuk diskusi kasus, bimbingan dosen, dan presentasi kelompok.', 'photo' => 'diskusi'],
            ['name' => 'Ruang Keterampilan Klinik', 'description' => 'Ruang latihan pemeriksaan pasien dengan manekin sebelum mahasiswa ke lahan praktik.', 'photo' => 'hero'],
            ['name' => 'Ruang Praktik Kebidanan', 'description' => 'Ruang simulasi pemeriksaan ibu dan anak serta penatalaksanaan persalinan.', 'photo' => 'rawat-inap'],
        ];

        foreach ($rows as $row) {
            Facility::updateOrCreate(
                ['name' => $row['name']],
                [
                    'description' => $row['description'],
                    'photo_path' => $images[$row['photo']],
                ]
            );
        }
    }

    private function seedCampusProfile(array $images): void
    {
        CampusProfile::updateOrCreate(
            ['id' => 1],
            [
                'hero_title' => 'Belajar di kampus, terampil di lahan praktik',
                'hero_text' => 'Portal STIKES Bina Meratus menyajikan informasi lahan praktik, kuota tiap prodi, dan kontak mitra dalam satu tempat.',
                'head_name' => 'dr. H. Rahmad Hidayat, M.Kes.',
                'head_photo_path' => $images['ketua'],
                'welcome' => "Selamat datang di STIKES Bina Meratus.\n\nKami menyiapkan pembelajaran yang terhubung dengan layanan kesehatan nyata agar mahasiswa siap bekerja setelah lulus.",
                'vision' => 'Menjadi sekolah tinggi kesehatan yang menghasilkan tenaga kesehatan kompeten dan beretika.',
                'mission' => "Menyelenggarakan pendidikan kesehatan yang berbasis kompetensi.\nMenjalin kerja sama praktik dengan fasilitas kesehatan mitra.\nMendukung mahasiswa melalui informasi lahan praktik yang jelas dan mutakhir.",
            ]
        );
    }
}
