<?php

use App\Models\Information;
use App\Models\News;
use App\Models\Vision;

it('strips dangerous html from rich text columns', function () {
    $news = News::factory()->create([
        'description' => '<p onclick="x()">Halo <strong>dunia</strong></p><script>alert(1)</script>'
            .'<img src="https://x.test/a.jpg" onerror="alert(1)"><a href="javascript:alert(1)">klik</a>',
    ]);

    $html = $news->fresh()->description;

    expect($html)->toContain('<strong>dunia</strong>')
        ->toContain('<img src="https://x.test/a.jpg"')
        ->not->toContain('<script')
        ->not->toContain('onerror')
        ->not->toContain('onclick')
        ->not->toContain('javascript:');
});

it('keeps the formatting the rich editor produces', function () {
    $html = '<h2>Judul</h2><ul><li>satu</li></ul><blockquote>kutip</blockquote>'
        .'<table><tbody><tr><td>a</td></tr></tbody></table><a href="https://smkn1amuntai.sch.id" target="_blank">tautan</a>';

    $info = Information::factory()->create(['description' => $html]);

    expect($info->fresh()->description)->toContain('<h2>Judul</h2>')
        ->toContain('<li>satu</li>')
        ->toContain('<blockquote>kutip</blockquote>')
        ->toContain('<td>a</td>')
        ->toContain('rel="noreferrer noopener"');
});

it('purifies single-content html columns too', function () {
    $vision = Vision::create(['visi' => 'Visi', 'misi' => '<p>Misi</p><script>x</script>', 'tujuan' => '-', 'sasaran' => '-']);

    expect($vision->fresh()->misi)->toBe('<p>Misi</p>');
});
