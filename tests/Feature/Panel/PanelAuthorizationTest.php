<?php

use App\Filament\Admin\Widgets\SchoolStats;
use App\Models\User;
use Filament\Facades\Filament;

/** URL index semua Resource di panel admin. */
function adminResourceUrls(): array
{
    return collect(Filament::getPanel('admin')->getResources())
        ->mapWithKeys(fn (string $resource) => [$resource::getSlug() => '/admin/'.$resource::getSlug()])
        ->all();
}

it('renders every admin resource index and create page for an admin', function () {
    $this->actingAs(User::factory()->admin()->create());

    foreach (Filament::getPanel('admin')->getResources() as $resource) {
        $this->get($resource::getUrl('index', panel: 'admin'))->assertOk();
        if ($resource::hasPage('create')) {
            $this->get($resource::getUrl('create', panel: 'admin'))->assertOk();
        }
    }
});

it('limits osis to berita and informasi', function () {
    $this->actingAs(User::factory()->osis()->create());

    foreach (adminResourceUrls() as $slug => $url) {
        $expected = in_array($slug, ['berita', 'informasi'], true) ? 200 : 403;
        expect($this->get($url)->status())->toBe($expected, "/admin/{$slug}");
    }
});

it('hides admin-only menus from osis navigation', function () {
    $this->actingAs(User::factory()->osis()->create());

    $this->get('/admin')->assertOk()
        ->assertSee('Berita')->assertSee('Informasi')
        ->assertDontSee('Prestasi')->assertDontSee('Unduhan')->assertDontSee('Materi E-learning');
});

it('shows school statistics to admin only', function () {
    User::factory()->count(2)->guru()->create();

    $this->actingAs(User::factory()->admin()->create());
    \Pest\Livewire\livewire(SchoolStats::class)->assertOk()->assertSee('Guru');
    expect(SchoolStats::canView())->toBeTrue();
});

it('hides school statistics from osis', function () {
    $this->actingAs(User::factory()->osis()->create());
    expect(SchoolStats::canView())->toBeFalse();
});
