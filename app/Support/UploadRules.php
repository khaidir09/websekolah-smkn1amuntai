<?php

namespace App\Support;

/**
 * Aturan validasi upload bersama untuk panel Filament dan API.
 * Tanpa `required`/`nullable`; pemanggil yang menambahkannya.
 */
final class UploadRules
{
    /** Gambar (dibaca dari isi file, bukan nama). Default 2 MB; foto berita memakai 5120. */
    public static function image(int $maxKb = 2048): array
    {
        return ['image', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"];
    }

    /** Dokumen kantor, misalnya materi e-learning dan tata tertib. */
    public static function document(): array
    {
        return ['file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx', 'max:10240'];
    }

    /** Lampiran informasi dan unduhan: dokumen, gambar, atau arsip. */
    public static function attachment(): array
    {
        return ['file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,png,jpeg,jpg,zip,rar', 'max:10240'];
    }
}
