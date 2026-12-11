<?php

use App\Enums\Role;
use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\Competency;
use App\Models\CompetencyGallery;
use App\Models\Course;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\FacilityGallery;
use App\Models\User;
use App\Models\VideoCategory;
use App\Models\VideoItem;
use Illuminate\Support\Facades\DB;

it('lists agendas', function () {
    Agenda::create(['name' => 'Upacara', 'date' => '17 Agustus 2026', 'time' => '07.00', 'location' => 'Lapangan']);

    $this->getJson('/api/v1/agendas')->assertOk()
        ->assertExactJsonStructure(['data' => [['id', 'name', 'date', 'time', 'location']], 'links', 'meta']);
});

it('lists achievements newest first, nine per page, without trashed rows', function () {
    $trashed = Achievement::create(['name' => 'Lama', 'tingkat' => 'Kabupaten', 'year' => '2020', 'photo' => 'assets/prestasi/a.jpg']);
    $trashed->delete();
    Achievement::create(['name' => 'Juara LKS', 'tingkat' => 'Provinsi', 'year' => '2026', 'photo' => 'assets/prestasi/b.jpg']);

    $this->getJson('/api/v1/achievements')->assertOk()
        ->assertJsonPath('meta.per_page', 9)
        ->assertJsonPath('meta.total', 1)
        ->assertJsonPath('data.0.photo_url', url('storage/assets/prestasi/b.jpg'));
});

it('lists facilities with galleries and cleaned html', function () {
    $facility = Facility::create(['name' => 'Lab Komputer', 'description' => '<p>Lab</p>']);
    FacilityGallery::create(['facilities_id' => $facility->id, 'photos' => 'assets/facility/a.jpg']);
    DB::table('facilities')->where('id', $facility->id)->update(['description' => '<p>Lab</p><iframe src="https://evil.test"></iframe>']);

    $this->getJson('/api/v1/facilities')->assertOk()
        ->assertJsonPath('data.0.slug', 'lab-komputer')
        ->assertJsonPath('data.0.description', '<p>Lab</p>')
        ->assertJsonPath('data.0.galleries.0.photo_url', url('storage/assets/facility/a.jpg'));
});

it('lists extracurriculars and courses filtered by category', function () {
    Extracurricular::create(['name' => 'Pramuka', 'mentor' => 'Pak Budi', 'photo' => 'assets/ekstrakurikuler/a.jpg', 'phone' => '0812']);
    Course::create(['name' => 'Matematika', 'category' => 'Muatan Nasional']);
    Course::create(['name' => 'Jaringan Dasar', 'category' => 'Kompetensi Keahlian']);

    $this->getJson('/api/v1/extracurriculars')->assertOk()->assertJsonPath('data.0.mentor', 'Pak Budi');
    $this->getJson('/api/v1/courses')->assertOk()->assertJsonPath('meta.total', 2);
    $this->getJson('/api/v1/courses?category=Muatan%20Nasional')->assertOk()
        ->assertJsonPath('meta.total', 1)
        ->assertJsonPath('data.0.name', 'Matematika');
});

it('lists video categories with counts and shows one category', function () {
    $cat = VideoCategory::create(['name' => 'Video Kegiatan']);
    VideoItem::create(['name' => 'A', 'videos' => 'https://www.youtube.com/embed/aaa', 'video_categories_id' => $cat->id]);
    $newest = VideoItem::create(['name' => 'B', 'videos' => 'https://www.youtube.com/embed/bbb', 'video_categories_id' => $cat->id]);

    $this->getJson('/api/v1/videos')->assertOk()
        ->assertJsonPath('data.0.slug', 'video-kegiatan')
        ->assertJsonPath('data.0.videos_count', 2)
        ->assertJsonMissingPath('data.0.videos');

    $this->getJson("/api/v1/videos/{$cat->id}")->assertOk()
        ->assertJsonPath('data.videos.0.id', $newest->id)
        ->assertJsonPath('data.videos.0.embed_url', 'https://www.youtube.com/embed/bbb');

    $this->getJson('/api/v1/videos/999999')->assertNotFound();
});

it('shows a competency with galleries and only public teacher fields', function () {
    $competency = Competency::factory()->create(['name' => 'Teknik Komputer dan Jaringan']);
    CompetencyGallery::create(['competencies_id' => $competency->id, 'photos' => 'assets/competency/a.jpg']);
    $teacher = User::factory()->guru()->create([
        'competencies_id' => $competency->id, 'phone_number' => '08123', 'address' => 'Jl. Rahasia', 'nik' => '6308',
    ]);
    User::factory()->siswa()->create(['competencies_id' => $competency->id]);

    $this->getJson('/api/v1/competencies')->assertOk()
        ->assertJsonPath('data.0.slug', 'teknik-komputer-dan-jaringan')
        ->assertJsonMissingPath('data.0.teachers');

    $this->getJson("/api/v1/competencies/{$competency->id}")->assertOk()
        ->assertJsonPath('data.galleries.0.photo_url', url('storage/assets/competency/a.jpg'))
        ->assertJsonCount(1, 'data.teachers')
        ->assertExactJsonStructure(['data' => ['id', 'name', 'slug', 'description', 'muatan', 'prospek', 'galleries' => [['id', 'photo_url']], 'teachers' => [['id', 'name', 'avatar_url']]]])
        ->assertJsonPath('data.teachers.0.id', $teacher->id);

    $competency->delete();
    $this->getJson("/api/v1/competencies/{$competency->id}")->assertNotFound();
});

it('does not expose teachers who lost the guru role on the competency page', function () {
    $competency = Competency::factory()->create();
    $user = User::factory()->guru()->create(['competencies_id' => $competency->id]);
    $user->removeRole(Role::Guru);

    $this->getJson("/api/v1/competencies/{$competency->id}")->assertJsonCount(0, 'data.teachers');
});
