<?php

use App\Models\Information;
use App\Models\News;
use Illuminate\Support\Facades\DB;

it('lists news newest first with pagination envelope', function () {
    $old = News::factory()->create(['created_at' => now()->subDays(2)]);
    $new = News::factory()->create(['created_at' => now()]);

    $this->getJson('/api/v1/news')->assertOk()
        ->assertJsonStructure(['data' => [['id', 'title', 'slug', 'excerpt', 'photo_url', 'created_at']], 'links', 'meta' => ['current_page', 'per_page', 'total']])
        ->assertJsonPath('data.0.id', $new->id)
        ->assertJsonPath('data.1.id', $old->id)
        ->assertJsonPath('meta.per_page', 6)
        ->assertJsonMissingPath('data.0.description');
});

it('caps per_page at 50 and falls back on invalid values', function (string $query, int $expected) {
    $this->getJson("/api/v1/news?per_page={$query}")->assertOk()->assertJsonPath('meta.per_page', $expected);
})->with([['1000', 50], ['0', 6], ['abc', 6], ['12', 12]]);

it('shows a news item with cleaned html and absolute photo url', function () {
    $news = News::factory()->create(['photo' => 'assets/berita/a.jpg']);
    DB::table('news')->where('id', $news->id)->update([
        'description' => '<p>Isi</p><script>alert(1)</script><img src="https://x.test/a.jpg" onerror="alert(1)">',
    ]);

    $json = $this->getJson("/api/v1/news/{$news->id}")->assertOk()
        ->assertJsonPath('data.id', $news->id)
        ->assertJsonPath('data.slug', $news->slug)
        ->assertJsonPath('data.photo_url', url('storage/assets/berita/a.jpg'))
        ->json('data');

    expect($json['description'])->toContain('<p>Isi</p>')->not->toContain('<script')->not->toContain('onerror')
        ->and($json['excerpt'])->not->toContain('<');
});

it('returns json 404 for missing, non-numeric, or soft-deleted news', function () {
    $trashed = News::factory()->create();
    $trashed->delete();

    $this->getJson('/api/v1/news/999999')->assertNotFound()->assertJsonStructure(['message']);
    $this->get('/api/v1/news/abc')->assertNotFound()->assertHeader('Content-Type', 'application/json');
    $this->getJson("/api/v1/news/{$trashed->id}")->assertNotFound();
    $this->getJson('/api/v1/news')->assertJsonPath('meta.total', 0);
});

it('lists and shows informations with document url', function () {
    $info = Information::factory()->create(['document' => 'assets/informasi/a.pdf']);

    $this->getJson('/api/v1/informations')->assertOk()
        ->assertJsonPath('meta.per_page', 8)
        ->assertJsonPath('data.0.document_url', url('storage/assets/informasi/a.pdf'));

    $this->getJson("/api/v1/informations/{$info->id}")->assertOk()
        ->assertJsonPath('data.title', $info->title)
        ->assertJsonStructure(['data' => ['description']]);

    $this->getJson('/api/v1/informations/999999')->assertNotFound();
});
