<?php

namespace App\Filament\Forms;

use App\Support\UploadRules;
use Filament\Forms\Components\FileUpload;

/** Komponen FileUpload dengan disk, direktori lama (`assets/*`), dan aturan dari UploadRules. */
final class Uploads
{
    public static function image(string $name, string $directory, int $maxKb = 2048): FileUpload
    {
        return self::base($name, $directory)
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize($maxKb)
            ->rules(UploadRules::image($maxKb))
            ->helperText('JPG, PNG, atau WebP, maksimal '.self::size($maxKb).'.');
    }

    public static function document(string $name, string $directory): FileUpload
    {
        return self::base($name, $directory)
            ->maxSize(10240)
            ->rules(UploadRules::document())
            ->helperText('PDF, Word, Excel, atau PowerPoint, maksimal 10 MB.');
    }

    public static function attachment(string $name, string $directory): FileUpload
    {
        return self::base($name, $directory)
            ->maxSize(10240)
            ->rules(UploadRules::attachment())
            ->helperText('Dokumen, gambar, ZIP, atau RAR, maksimal 10 MB.');
    }

    private static function base(string $name, string $directory): FileUpload
    {
        return FileUpload::make($name)
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->downloadable()
            ->openable();
    }

    private static function size(int $kb): string
    {
        return ($kb % 1024 === 0 ? $kb / 1024 : round($kb / 1024, 1)).' MB';
    }
}
