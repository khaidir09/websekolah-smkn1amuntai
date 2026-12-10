<?php

namespace Tests\Feature\Security;

use App\Models\Competency;
use App\Models\CompetencyGallery;
use App\Models\Facility;
use App\Models\FacilityGallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    private $admin;
    private $facility;
    private $competency;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->admin = User::factory()->admin()->create();
        $this->facility = Facility::create(['name' => 'Lab Komputer', 'slug' => 'lab-komputer', 'description' => '-']);
        $this->competency = Competency::create(['name' => 'TKJ', 'muatan' => '-', 'prospek' => '-']);
    }

    public function test_gallery_delete_via_get_is_not_allowed()
    {
        $g = FacilityGallery::create(['photos' => 'assets/facility/a.jpg', 'facilities_id' => $this->facility->id]);
        $k = CompetencyGallery::create(['photos' => 'assets/competency/a.jpg', 'competencies_id' => $this->competency->id]);

        $this->actingAs($this->admin)->get("/admin/sarana/gallery/delete/{$g->id}")->assertStatus(404);
        $this->actingAs($this->admin)->get("/admin/kompetensi/gallery/delete/{$k->id}")->assertStatus(404);
        $this->assertNotNull(FacilityGallery::find($g->id));
        $this->assertNotNull(CompetencyGallery::find($k->id));
    }

    public function test_admin_deletes_gallery_image_via_delete()
    {
        $path = UploadedFile::fake()->image('a.jpg')->store('assets/facility', 'public');
        $g = FacilityGallery::create(['photos' => $path, 'facilities_id' => $this->facility->id]);

        $this->actingAs($this->admin)->delete(route('dashboard-sarana-gallery-delete', $g->id))
            ->assertRedirect(route('dashboard-sarana-details', $this->facility->id));

        $this->assertNull(FacilityGallery::find($g->id));
        Storage::disk('public')->assertMissing($path);

        $kpath = UploadedFile::fake()->image('b.jpg')->store('assets/competency', 'public');
        $k = CompetencyGallery::create(['photos' => $kpath, 'competencies_id' => $this->competency->id]);

        $this->actingAs($this->admin)->delete(route('dashboard-kompetensi-gallery-delete', $k->id))
            ->assertRedirect(route('dashboard-kompetensi-details', $this->competency->id));

        $this->assertNull(CompetencyGallery::find($k->id));
        Storage::disk('public')->assertMissing($kpath);
    }

    public function test_gallery_upload_rejects_php_and_svg()
    {
        $bad = [
            UploadedFile::fake()->create('x.php', 1, 'application/x-php'),
            UploadedFile::fake()->create('x.svg', 10, 'image/svg+xml'),
        ];

        foreach ($bad as $file) {
            $this->actingAs($this->admin)->post(route('dashboard-sarana-gallery-upload'), [
                'photos' => $file, 'facilities_id' => $this->facility->id,
            ])->assertSessionHasErrors('photos');

            $this->actingAs($this->admin)->post(route('dashboard-kompetensi-gallery-upload'), [
                'photos' => $file, 'competencies_id' => $this->competency->id,
            ])->assertSessionHasErrors('photos');
        }

        $this->assertSame(0, FacilityGallery::count());
        $this->assertSame(0, CompetencyGallery::count());
    }

    public function test_gallery_upload_rejects_over_2mb()
    {
        $this->actingAs($this->admin)->post(route('dashboard-sarana-gallery-upload'), [
            'photos' => UploadedFile::fake()->image('big.jpg')->size(2049),
            'facilities_id' => $this->facility->id,
        ])->assertSessionHasErrors('photos');

        $this->assertSame(0, FacilityGallery::count());
    }

    public function test_gallery_upload_accepts_jpg()
    {
        $this->actingAs($this->admin)->post(route('dashboard-sarana-gallery-upload'), [
            'photos' => UploadedFile::fake()->image('ok.jpg'),
            'facilities_id' => $this->facility->id,
        ])->assertRedirect(route('dashboard-sarana-details', $this->facility->id));

        Storage::disk('public')->assertExists(FacilityGallery::first()->photos);
    }

    public function test_detail_pages_render_delete_form()
    {
        $g = FacilityGallery::create(['photos' => 'assets/facility/a.jpg', 'facilities_id' => $this->facility->id]);
        $k = CompetencyGallery::create(['photos' => 'assets/competency/a.jpg', 'competencies_id' => $this->competency->id]);

        $this->actingAs($this->admin)->get(route('dashboard-sarana-details', $this->facility->id))
            ->assertOk()
            ->assertSee(route('dashboard-sarana-gallery-delete', $g->id), false)
            ->assertSee('name="_method" value="DELETE"', false);

        $this->actingAs($this->admin)->get(route('dashboard-kompetensi-details', $this->competency->id))
            ->assertOk()
            ->assertSee(route('dashboard-kompetensi-gallery-delete', $k->id), false);
    }
}
