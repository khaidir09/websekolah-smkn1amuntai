<?php

use App\Filament\Admin\Resources\News\Pages\CreateNews;
use App\Filament\Admin\Resources\News\Pages\EditNews;
use App\Filament\Admin\Resources\News\Pages\ListNews;
use App\Models\News;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Livewire\livewire;

beforeEach(function () {
    Storage::fake('public');
    Filament::setCurrentPanel('admin');
});

it('lets osis create news with a jpg photo', function () {
    $this->actingAs(User::factory()->osis()->create());

    livewire(CreateNews::class)
        ->fillForm([
            'title' => 'Juara LKS',
            'photo' => UploadedFile::fake()->image('ok.jpg'),
            'description' => '<p>Isi</p><script>alert(1)</script>',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $news = News::sole();
    expect($news->slug)->toBe('juara-lks')
        ->and($news->link_facebook)->toBe('-')
        ->and($news->description)->toBe('<p>Isi</p>')
        ->and($news->photo)->toStartWith('assets/berita/');
    Storage::disk('public')->assertExists($news->photo);
});

it('rejects an svg photo with a script inside', function () {
    $this->actingAs(User::factory()->osis()->create());
    $svg = UploadedFile::fake()->createWithContent('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');

    livewire(CreateNews::class)
        ->fillForm(['title' => 'SVG', 'photo' => $svg, 'description' => '<p>x</p>'])
        ->call('create')
        ->assertHasFormErrors(['photo']);

    expect(News::count())->toBe(0);
});

it('requires a photo instead of failing with a 500', function () {
    $this->actingAs(User::factory()->osis()->create());

    livewire(CreateNews::class)
        ->fillForm(['title' => 'Tanpa Foto', 'description' => '<p>x</p>'])
        ->call('create')
        ->assertHasFormErrors(['photo' => 'required']);
});

it('replaces the photo and deletes the old file', function () {
    $this->actingAs(User::factory()->admin()->create());
    $old = UploadedFile::fake()->image('lama.jpg')->store('assets/berita', 'public');
    $news = News::factory()->create(['photo' => $old]);

    livewire(EditNews::class, ['record' => $news->getRouteKey()])
        ->fillForm(['photo' => [UploadedFile::fake()->image('baru.jpg')]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($news->fresh()->photo)->not->toBe($old);
    Storage::disk('public')->assertMissing($old);
});

it('lists news for osis', function () {
    $this->actingAs(User::factory()->osis()->create());
    $news = News::factory()->count(2)->create();

    livewire(ListNews::class)->assertCanSeeTableRecords($news);
});
