<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrdTest extends TestCase
{
    use RefreshDatabase;

    public function test_t1_pengunjung_yang_membuka_admin_diarahkan_ke_halaman_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_t2_editor_mendapat_403_di_manajemen_pengguna(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/create')->assertForbidden();
    }

    public function test_t3_editor_mendapat_403_di_lahan_praktik_tetapi_bisa_membuat_berita(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $program = $this->createProgram('S1 Keperawatan');

        $this->actingAs($editor)->get('/admin/practice-sites')->assertForbidden();
        $this->actingAs($editor)->post('/admin/practice-sites', $this->sitePayload([$program]))
            ->assertForbidden();

        $this->actingAs($editor)->post('/admin/posts', [
            'title' => 'Berita Contoh Editor',
            'body' => 'Isi berita contoh yang ditulis editor.',
            'published_at' => now()->subDay()->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'title' => 'Berita Contoh Editor',
            'user_id' => $editor->id,
        ]);
    }

    public function test_t4_admin_membuat_lahan_dengan_dua_prodi_dan_kuotanya_tersimpan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $nursing = $this->createProgram('S1 Keperawatan');
        $pharmacy = $this->createProgram('S1 Farmasi');
        $midwifery = $this->createProgram('D3 Kebidanan');

        $this->actingAs($admin)->post('/admin/practice-sites', $this->sitePayload([$nursing, $pharmacy, $midwifery], [
            'name' => 'Rumah Sakit Contoh T4',
            'programs' => [
                $nursing->id => ['selected' => '1', 'quota' => '12'],
                $pharmacy->id => ['selected' => '1', 'quota' => '7'],
                $midwifery->id => ['selected' => '0', 'quota' => ''],
            ],
        ]))->assertRedirect(route('admin.practice-sites.index'));

        $site = PracticeSite::where('name', 'Rumah Sakit Contoh T4')->firstOrFail();
        $this->assertDatabaseHas('practice_site_study_program', [
            'practice_site_id' => $site->id,
            'study_program_id' => $nursing->id,
            'quota' => 12,
        ]);
        $this->assertDatabaseHas('practice_site_study_program', [
            'practice_site_id' => $site->id,
            'study_program_id' => $pharmacy->id,
            'quota' => 7,
        ]);
        $this->assertDatabaseMissing('practice_site_study_program', [
            'practice_site_id' => $site->id,
            'study_program_id' => $midwifery->id,
        ]);

        $this->actingAs($admin)->delete("/admin/study-programs/{$nursing->id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('study_programs', ['id' => $nursing->id]);

        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_t5_filter_prodi_hanya_menampilkan_lahan_milik_prodi_itu(): void
    {
        $nursing = $this->createProgram('S1 Keperawatan');
        $pharmacy = $this->createProgram('S1 Farmasi');

        $this->createSite('Contoh RS A', [$nursing->id => 5, $pharmacy->id => 3]);
        $this->createSite('Contoh Puskesmas B', [$nursing->id => 4]);
        $onlyPharmacy = $this->createSite('Contoh Apotek C', [$pharmacy->id => 6]);

        $filtered = PracticeSite::active()
            ->whereHas('studyPrograms', fn ($query) => $query->where('study_programs.id', $nursing->id))
            ->orderBy('name')
            ->get();

        $this->assertCount(2, $filtered);
        $this->assertSame(['Contoh Puskesmas B', 'Contoh RS A'], $filtered->pluck('name')->all());
        $this->assertTrue($filtered->every(fn ($site) => $site->studyPrograms->contains('id', $nursing->id)));
        $this->assertFalse($filtered->contains('id', $onlyPharmacy->id));
    }

    public function test_t6_lahan_nonaktif_dan_berita_yang_belum_terbit_menghasilkan_404(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $program = $this->createProgram('S1 Keperawatan');

        $inactive = $this->createSite('Contoh Klinik Nonaktif', [$program->id => 4], false);
        $active = $this->createSite('Contoh Klinik Aktif', [$program->id => 4], true);

        $draft = Post::create([
            'user_id' => $editor->id,
            'title' => 'Berita Contoh Belum Terbit',
            'body' => 'Isi berita contoh yang belum waktunya terbit.',
            'published_at' => now()->addDays(3),
        ]);
        $published = Post::create([
            'user_id' => $editor->id,
            'title' => 'Berita Contoh Sudah Terbit',
            'body' => 'Isi berita contoh yang sudah terbit.',
            'published_at' => now()->subDay(),
        ]);

        $this->assertFalse(PracticeSite::active()->whereKey($inactive->id)->exists());
        $this->assertTrue(PracticeSite::active()->whereKey($active->id)->exists());
        $this->assertFalse(Post::published()->whereKey($draft->id)->exists());
        $this->assertTrue(Post::published()->whereKey($published->id)->exists());

        $this->get('/lahan-praktik/'.$inactive->slug)->assertNotFound();
        $this->get('/berita/'.$draft->slug)->assertNotFound();
    }

    public function test_t7_dua_lahan_dengan_nama_sama_mendapat_slug_berbeda(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $program = $this->createProgram('S1 Keperawatan');

        $this->actingAs($admin)->post('/admin/practice-sites', $this->sitePayload([$program], [
            'name' => 'Contoh Klinik Kembar',
        ]))->assertRedirect(route('admin.practice-sites.index'));

        $this->actingAs($admin)->post('/admin/practice-sites', $this->sitePayload([$program], [
            'name' => 'Contoh Klinik Kembar',
        ]))->assertRedirect(route('admin.practice-sites.index'));

        $sites = PracticeSite::where('name', 'Contoh Klinik Kembar')->orderBy('id')->get();
        $this->assertCount(2, $sites);
        $this->assertSame('contoh-klinik-kembar', $sites[0]->slug);
        $this->assertSame('contoh-klinik-kembar-2', $sites[1]->slug);
    }

    public function test_t8_kuota_kosong_atau_di_luar_1_sampai_200_ditolak(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $program = $this->createProgram('S1 Keperawatan');

        foreach (['', '0', '201'] as $quota) {
            $this->flushSession();

            $this->actingAs($admin)->post('/admin/practice-sites', $this->sitePayload([$program], [
                'name' => 'Contoh Lahan Uji Kuota',
                'programs' => [$program->id => ['selected' => '1', 'quota' => $quota]],
            ]))->assertSessionHasErrors("programs.{$program->id}.quota");
        }

        $this->assertDatabaseCount('practice_sites', 0);
    }

    private function createProgram(string $name): StudyProgram
    {
        return StudyProgram::create([
            'name' => $name,
            'degree' => strtok($name, ' '),
            'description' => 'Deskripsi program studi contoh.',
        ]);
    }

    private function createSite(string $name, array $quotas, bool $isActive = true): PracticeSite
    {
        $site = PracticeSite::create([
            'name' => $name,
            'type' => 'klinik',
            'city' => 'Kota Contoh',
            'address' => 'Jalan Contoh Nomor 1',
            'phone' => '0511-0000001',
            'services' => 'Pelayanan contoh.',
            'is_active' => $isActive,
        ]);

        foreach ($quotas as $programId => $quota) {
            $site->studyPrograms()->attach($programId, ['quota' => $quota]);
        }

        return $site;
    }

    private function sitePayload(array $programs, array $overrides = []): array
    {
        $selected = [];
        foreach ($programs as $program) {
            $selected[$program->id] = ['selected' => '1', 'quota' => '10'];
        }

        return array_merge([
            'name' => 'Contoh Klinik Uji',
            'type' => 'klinik',
            'city' => 'Kota Contoh',
            'address' => 'Jalan Contoh Nomor 1',
            'phone' => '0511-0000001',
            'services' => 'Pelayanan contoh.',
            'is_active' => '1',
            'programs' => $selected,
        ], $overrides);
    }
}
