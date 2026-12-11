<?php

use App\Support\UploadRules;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;

function uploadPasses(UploadedFile $file, array $rules): bool
{
    return Validator::make(['f' => $file], ['f' => ['required', ...$rules]])->passes();
}

function realUpload(string $name, string $content, string $clientMime): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'upl');
    file_put_contents($path, $content);

    return new UploadedFile($path, $name, $clientMime, null, true);
}

it('rejects non-images for image uploads', function (UploadedFile $f) {
    expect(uploadPasses($f, UploadRules::image()))->toBeFalse();
})->with([
    'php' => fn () => UploadedFile::fake()->create('x.php', 1, 'application/x-php'),
    'svg' => fn () => UploadedFile::fake()->create('x.svg', 10, 'image/svg+xml'),
    // File asli (bukan fake): fake menebak MIME dari nama, sedangkan request nyata membaca isi file.
    'php as jpg' => fn () => realUpload('x.jpg', "<?php system('id');", 'image/jpeg'),
    'over 2 MB' => fn () => UploadedFile::fake()->image('big.jpg')->size(2049),
]);

it('accepts jpg, png and webp images', function (string $name) {
    expect(uploadPasses(UploadedFile::fake()->image($name), UploadRules::image()))->toBeTrue();
})->with(['a.jpg', 'a.png', 'a.webp']);

it('allows a larger limit for news photos', function () {
    $f = fn () => UploadedFile::fake()->image('b.jpg')->size(4000);

    expect(uploadPasses($f(), UploadRules::image(5120)))->toBeTrue()
        ->and(uploadPasses($f(), UploadRules::image()))->toBeFalse();
});

it('rejects executables in documents and attachments', function () {
    $php = UploadedFile::fake()->create('x.php', 1, 'application/x-php');

    expect(uploadPasses($php, UploadRules::document()))->toBeFalse()
        ->and(uploadPasses($php, UploadRules::attachment()))->toBeFalse()
        ->and(uploadPasses(UploadedFile::fake()->create('a.pdf', 100, 'application/pdf'), UploadRules::document()))->toBeTrue()
        ->and(uploadPasses(UploadedFile::fake()->create('a.zip', 100, 'application/zip'), UploadRules::attachment()))->toBeTrue()
        ->and(uploadPasses(UploadedFile::fake()->create('big.pdf', 10241, 'application/pdf'), UploadRules::document()))->toBeFalse();
});

it('reports errors in Indonesian', function () {
    $v = Validator::make(['f' => UploadedFile::fake()->create('x.php', 1)], ['f' => UploadRules::image()]);

    expect($v->errors()->first('f'))->toContain('gambar');
});

/** Membuat file OOXML minimal dengan urutan entri seperti Word/Excel/LibreOffice ([Content_Types].xml lebih dulu). */
function ooxmlFile(string $name, string $mainDir): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'ooxml');
    $zip = new ZipArchive;
    $zip->open($path, ZipArchive::OVERWRITE);
    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"/>');
    $zip->addFromString('_rels/.rels', '<?xml version="1.0"?><Relationships/>');
    $zip->addFromString("{$mainDir}/document.xml", '<?xml version="1.0"?><x/>');
    $zip->close();

    return new UploadedFile($path, $name, null, null, true);
}

it('accepts office open xml documents', function (string $name, string $dir) {
    $v = validator(['f' => ooxmlFile($name, $dir)], ['f' => UploadRules::document()]);

    expect($v->passes())->toBeTrue(implode(' ', $v->errors()->all()));
})->with([
    'docx' => ['materi.docx', 'word'],
    'xlsx' => ['nilai.xlsx', 'xl'],
    'pptx' => ['slide.pptx', 'ppt'],
]);
