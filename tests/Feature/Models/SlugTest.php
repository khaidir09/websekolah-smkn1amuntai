<?php

use App\Models\Facility;
use App\Models\Information;
use App\Models\News;
use App\Models\VideoCategory;
use Illuminate\Support\Facades\DB;

it('sets slug from title on create and on title change', function () {
    $n = News::create(['title' => 'Lama', 'description' => 'isi', 'photo' => 'assets/berita/a.jpg', 'link_facebook' => '-']);
    expect($n->slug)->toBe('lama');

    $n->update(['title' => 'Juara LKS 2026']);
    expect($n->fresh()->slug)->toBe('juara-lks-2026');
});

it('keeps an existing slug when only the body changes', function () {
    DB::table('information')->insert(['title' => 'Ujian Tahap 2', 'slug' => '', 'description' => 'a',
        'document' => 'x.pdf', 'created_at' => now(), 'updated_at' => now()]);

    $i = Information::first();
    $i->update(['description' => 'b']);

    expect($i->fresh()->slug)->toBe('');
});

it('slugs facilities and video categories from name', function () {
    expect(Facility::create(['name' => 'Lab Komputer & Jaringan', 'description' => '-'])->slug)
        ->toBe('lab-komputer-jaringan');
    expect(VideoCategory::create(['name' => 'Profil Sekolah'])->slug)->toBe('profil-sekolah');
});
