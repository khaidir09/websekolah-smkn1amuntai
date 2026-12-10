<?php

namespace Tests\Feature\Admin;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeritaSlugTest extends TestCase
{
    use RefreshDatabase;

    public function test_berita_update_slug_follows_title()
    {
        $admin = User::factory()->admin()->create();
        $news = News::create(['title' => 'Lama', 'slug' => 'lama', 'description' => 'isi', 'photo' => 'assets/berita/lama.jpg', 'link_facebook' => '-']);

        $this->actingAs($admin)->put(route('berita.update', $news->id), [
            'title' => 'Juara LKS 2026',
            'description' => 'isi',
        ])->assertRedirect(route('berita.index'));

        $this->assertSame('juara-lks-2026', $news->fresh()->slug);
    }
}
