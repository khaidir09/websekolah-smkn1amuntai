<?php

namespace Tests\Feature\Security;

use App\Models\ClassRoom;
use App\Models\Competency;
use App\Models\Course;
use App\Models\Elearning;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GuruScopeTest extends TestCase
{
    use RefreshDatabase;

    private $competency;
    private $course;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->competency = Competency::create(['name' => 'TKJ', 'muatan' => '-', 'prospek' => '-']);
        $this->course = Course::create(['name' => 'Jaringan Dasar']);
    }

    private function kelas(): int
    {
        return ClassRoom::create([
            'name' => 'Kelas ' . uniqid(),
            'users_id' => User::factory()->create()->id,
            'competencies_id' => $this->competency->id,
        ])->id;
    }

    private function materi(User $owner): Elearning
    {
        $path = UploadedFile::fake()->create('materi.pdf', 10, 'application/pdf')->store('assets/elearning', 'public');

        return Elearning::create([
            'judul_materi' => 'Materi ' . $owner->id,
            'courses_id' => $this->course->id,
            'class' => 'X',
            'competencies_id' => $this->competency->id,
            'users_id' => $owner->id,
            'document' => $path,
        ]);
    }

    private function payload(array $extra = []): array
    {
        return array_merge([
            'judul_materi' => 'Diubah',
            'courses_id' => $this->course->id,
            'class' => 'XI',
            'competencies_id' => $this->competency->id,
        ], $extra);
    }

    public function test_guru_cannot_edit_other_guru_elearning()
    {
        $a = User::factory()->guru()->create();
        $b = User::factory()->guru()->create();
        $milikB = $this->materi($b);

        $this->actingAs($a)->get(route('elearning.edit', $milikB->id))->assertNotFound();
        $this->actingAs($a)->put(route('elearning.update', $milikB->id), $this->payload())->assertNotFound();
        $this->actingAs($a)->delete(route('elearning.destroy', $milikB->id))->assertNotFound();

        $this->assertSame('Materi ' . $b->id, $milikB->fresh()->judul_materi);
    }

    public function test_guru_updates_own_elearning_without_changing_owner()
    {
        $a = User::factory()->guru()->create();
        $b = User::factory()->guru()->create();
        $milikA = $this->materi($a);

        $this->actingAs($a)->put(route('elearning.update', $milikA->id), $this->payload(['users_id' => $b->id]))
            ->assertRedirect(route('elearning.index'));

        $fresh = $milikA->fresh();
        $this->assertSame('Diubah', $fresh->judul_materi);
        $this->assertEquals($a->id, $fresh->users_id);
    }

    public function test_guru_store_ignores_users_id_from_request()
    {
        $a = User::factory()->guru()->create();
        $b = User::factory()->guru()->create();

        $this->actingAs($a)->post(route('elearning.store'), $this->payload([
            'users_id' => $b->id,
            'document' => UploadedFile::fake()->create('m.pdf', 10, 'application/pdf'),
        ]))->assertRedirect(route('elearning.index'));

        $this->assertEquals($a->id, Elearning::latest('id')->first()->users_id);
    }

    public function test_guru_can_delete_own_elearning()
    {
        $a = User::factory()->guru()->create();
        $milikA = $this->materi($a);
        $path = $milikA->document;

        $this->actingAs($a)->delete(route('elearning.destroy', $milikA->id))->assertRedirect(route('elearning.index'));

        $this->assertNull(Elearning::find($milikA->id));
        Storage::disk('public')->assertMissing($path);
    }

    public function test_wali_kelas_cannot_view_student_of_other_class()
    {
        $k1 = $this->kelas();
        $k2 = $this->kelas();
        $guru = User::factory()->guru($k1)->create();
        $siswaLain = User::factory()->siswa($k2)->create();

        $this->actingAs($guru)->get(route('siswa-kelas.edit', $siswaLain->id))->assertNotFound();
    }

    public function test_wali_kelas_can_view_own_student()
    {
        $k1 = $this->kelas();
        $guru = User::factory()->guru($k1)->create();
        $siswa = User::factory()->siswa($k1)->create();

        $this->actingAs($guru)->get(route('siswa-kelas.edit', $siswa->id))->assertOk();
    }

    public function test_guru_without_class_gets_403_on_class_students()
    {
        $guru = User::factory()->guru()->create();
        $siswa = User::factory()->siswa()->create();

        $this->actingAs($guru)->get(route('siswa-kelas.edit', $siswa->id))->assertForbidden();
        $this->actingAs($guru)->get(route('siswa-kelas.index'), ['X-Requested-With' => 'XMLHttpRequest'])->assertForbidden();
    }

    public function test_siswa_kelas_exposes_only_read_routes()
    {
        $this->assertFalse(\Route::has('siswa-kelas.store'));
        $this->assertFalse(\Route::has('siswa-kelas.update'));
        $this->assertFalse(\Route::has('siswa-kelas.destroy'));
    }
}
