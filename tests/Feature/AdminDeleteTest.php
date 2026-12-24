<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_menghapus_data_beserta_fotonya(): void
    {
        config(['filesystems.media' => 'public']);
        Storage::fake('public');
        Storage::disk('public')->put('practice-sites/a.jpg', 'x');
        Storage::disk('public')->put('facilities/b.jpg', 'x');

        $admin = User::factory()->create(['role' => 'admin']);
        $other = User::factory()->create(['role' => 'editor']);
        $program = StudyProgram::create([
            'name' => 'S1 Contoh', 'degree' => 'S1', 'description' => 'Contoh.',
        ]);
        $site = PracticeSite::create([
            'name' => 'Klinik Contoh Hapus', 'type' => 'klinik', 'city' => 'Kota Contoh',
            'address' => 'Jalan Contoh 1', 'services' => 'Contoh.', 'is_active' => true,
            'photo_path' => 'practice-sites/a.jpg',
        ]);
        $site->studyPrograms()->attach($program->id, ['quota' => 5]);
        $facility = Facility::create([
            'name' => 'Ruang Contoh', 'description' => 'Contoh.', 'photo_path' => 'facilities/b.jpg',
        ]);
        $content = ['user_id' => $admin->id, 'title' => 'Contoh', 'body' => 'Contoh.', 'published_at' => now()];
        $post = Post::create($content);
        $announcement = Announcement::create($content);

        $this->actingAs($admin);
        // Lahan dihapus lebih dulu, karena prodi yang masih dipakai lahan tidak bisa dihapus.
        foreach ([
            "practice-sites/{$site->id}", "study-programs/{$program->id}", "facilities/{$facility->id}",
            "posts/{$post->id}", "announcements/{$announcement->id}", "users/{$other->id}",
        ] as $path) {
            $this->delete("/admin/{$path}")->assertRedirect()->assertSessionHas('status');
        }

        foreach ([$site, $program, $facility, $post, $announcement, $other] as $model) {
            $this->assertModelMissing($model);
        }
        $this->assertDatabaseCount('practice_site_study_program', 0);
        Storage::disk('public')->assertMissing(['practice-sites/a.jpg', 'facilities/b.jpg']);
    }
}
