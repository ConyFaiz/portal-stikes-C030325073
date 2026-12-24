<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\CampusProfile;
use App\Models\Facility;
use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_halaman_publik_menampilkan_data_dari_database(): void
    {
        $user = User::factory()->create(['role' => 'editor']);
        $program = $this->program('S1 Keperawatan');
        $site = $this->site('Rumah Sakit Contoh Sriwijaya', $program->id);
        $post = Post::create([
            'user_id' => $user->id,
            'title' => 'Berita Contoh Publik',
            'body' => "Baris pertama berita.\nBaris kedua berita.",
            'published_at' => now()->subDay(),
        ]);
        $announcement = Announcement::create([
            'user_id' => $user->id,
            'title' => 'Pengumuman Contoh Publik',
            'body' => 'Isi pengumuman contoh.',
            'published_at' => now()->subDay(),
        ]);
        Facility::create(['name' => 'Laboratorium Contoh', 'description' => 'Ruang simulasi.']);
        CampusProfile::create([
            'hero_title' => 'Belajar di kampus, terampil di lahan praktik',
            'hero_text' => 'Portal informasi lahan praktik.',
            'head_name' => 'Ketua Contoh',
            'welcome' => 'Selamat datang.',
            'vision' => 'Visi contoh.',
            'mission' => "Misi satu.\nMisi dua.",
        ]);

        $this->get('/')->assertOk()->assertSee('Belajar di kampus, terampil di lahan praktik')
            ->assertSee('S1 Keperawatan')->assertSee('Berita Contoh Publik');
        $this->get('/profil')->assertOk()->assertSee('Visi contoh.')->assertSee('Misi satu.');
        $this->get('/prodi')->assertOk()->assertSee('S1 Keperawatan');
        $this->get('/prodi/'.$program->slug)->assertOk()->assertSee($site->name)->assertSee('12 mahasiswa');
        $this->get('/lahan-praktik')->assertOk()->assertSee($site->name)
            ->assertSee('S1 Keperawatan')->assertSee('>12</span>', false);
        $this->get('/lahan-praktik/'.$site->slug)->assertOk()->assertSee('Kuota per program studi')
            ->assertSee('12 mahasiswa')->assertSee('Jalan Contoh Nomor 1');
        $this->get('/berita')->assertOk()->assertSee('Berita Contoh Publik');
        $this->get('/berita/'.$post->slug)->assertOk()->assertSee('Baris pertama berita.');
        $this->get('/pengumuman')->assertOk()->assertSee('Pengumuman Contoh Publik');
        $this->get('/pengumuman/'.$announcement->slug)->assertOk()->assertSee('Isi pengumuman contoh.');
        $this->get('/fasilitas')->assertOk()->assertSee('Laboratorium Contoh');
    }

    public function test_filter_lahan_praktik_bisa_digabungkan_dan_paginasi_mempertahankan_filter(): void
    {
        $nursing = $this->program('S1 Keperawatan');
        $pharmacy = $this->program('S1 Farmasi');

        $matching = $this->site('Puskesmas Contoh Banjarbaru', $nursing->id, [
            'type' => 'puskesmas', 'city' => 'Banjarbaru',
        ]);
        $this->site('Rumah Sakit Contoh Banjarbaru', $nursing->id, [
            'type' => 'rumah-sakit', 'city' => 'Banjarbaru',
        ]);
        $this->site('Puskesmas Contoh Martapura', $pharmacy->id, [
            'type' => 'puskesmas', 'city' => 'Kabupaten Banjar',
        ]);

        for ($i = 1; $i <= 9; $i++) {
            $this->site("Klinik Contoh Tambahan {$i}", $nursing->id);
        }

        $this->get('/lahan-praktik')->assertOk()->assertSee('12 lahan praktik ditemukan')
            ->assertSee('Menampilkan 1–9 dari 12');

        $filter = '/lahan-praktik?q=Contoh+Banjarbaru&prodi=s1-keperawatan&jenis=puskesmas&kota=Banjarbaru';
        $this->get($filter)->assertOk()->assertSee('1 lahan praktik ditemukan')
            ->assertSee($matching->name)->assertDontSee('Rumah Sakit Contoh Banjarbaru');

        $pageTwo = e(route('practice-sites.index', ['prodi' => 's1-keperawatan', 'page' => 2]));
        $this->get('/lahan-praktik?prodi=s1-keperawatan')->assertOk()
            ->assertSee('11 lahan praktik ditemukan')->assertSee($pageTwo, false);

        $this->get('/lahan-praktik?q=tidak-ada-yang-cocok')->assertOk()
            ->assertSee('Belum ada lahan praktik yang cocok')->assertSee('Hapus filter');
    }

    public function test_konten_nonaktif_dan_belum_terbit_menghasilkan_404(): void
    {
        $user = User::factory()->create(['role' => 'editor']);
        $program = $this->program('S1 Keperawatan');
        $inactive = $this->site('Klinik Contoh Nonaktif', $program->id, ['is_active' => false]);
        $draftPost = Post::create([
            'user_id' => $user->id,
            'title' => 'Berita Contoh Draft',
            'body' => 'Belum terbit.',
            'published_at' => now()->addDay(),
        ]);
        $draftAnnouncement = Announcement::create([
            'user_id' => $user->id,
            'title' => 'Pengumuman Contoh Draft',
            'body' => 'Belum terbit.',
            'published_at' => now()->addDay(),
        ]);

        $this->get('/lahan-praktik/'.$inactive->slug)->assertNotFound();
        $this->get('/berita/'.$draftPost->slug)->assertNotFound();
        $this->get('/pengumuman/'.$draftAnnouncement->slug)->assertNotFound();
    }

    private function program(string $name): StudyProgram
    {
        return StudyProgram::create([
            'name' => $name,
            'degree' => strtok($name, ' '),
            'description' => 'Deskripsi program studi contoh.',
        ]);
    }

    private function site(string $name, int $programId, array $overrides = []): PracticeSite
    {
        $site = PracticeSite::create(array_merge([
            'name' => $name,
            'type' => 'klinik',
            'city' => 'Banjarbaru',
            'address' => 'Jalan Contoh Nomor 1',
            'phone' => null,
            'services' => 'Pelayanan contoh.',
            'is_active' => true,
        ], $overrides));
        $site->studyPrograms()->attach($programId, ['quota' => 12]);

        return $site;
    }
}
