<?php

use App\Events\ContentChanged;
use App\Models\Download;
use App\Models\News;
use App\Models\Suggestion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;

it('dispatches ContentChanged when public content is saved or deleted', function () {
    Event::fake([ContentChanged::class]);
    $news = News::factory()->create();
    $news->update(['title' => 'Baru']);
    $news->delete();

    Event::assertDispatched(ContentChanged::class, fn ($e) => $e->type === 'news' && $e->id === $news->id && $e->action === 'saved');
    Event::assertDispatched(ContentChanged::class, fn ($e) => $e->type === 'news' && $e->action === 'deleted');
});

it('does not dispatch ContentChanged for private data', function () {
    Event::fake([ContentChanged::class]);
    Suggestion::create(['name' => 'A', 'phone_number' => '08', 'saran' => 'x']);

    Event::assertNotDispatched(ContentChanged::class);
});

it('deletes the old file when it is replaced and when the record is deleted', function () {
    Storage::fake('public');
    $old = UploadedFile::fake()->create('a.pdf', 5, 'application/pdf')->store('assets/download', 'public');
    $new = UploadedFile::fake()->create('b.pdf', 5, 'application/pdf')->store('assets/download', 'public');
    $download = Download::create(['name' => 'Formulir', 'document' => $old]);

    $download->update(['document' => $new]);
    Storage::disk('public')->assertMissing($old);
    Storage::disk('public')->assertExists($new);

    $download->delete();
    Storage::disk('public')->assertMissing($new);
});

it('never deletes files outside assets/', function () {
    Storage::fake('public');
    Storage::disk('public')->put('penting.txt', 'x');
    Download::create(['name' => 'X', 'document' => 'penting.txt'])->delete();
    Download::create(['name' => 'Y', 'document' => 'assets/../penting.txt'])->delete();

    Storage::disk('public')->assertExists('penting.txt');
});
