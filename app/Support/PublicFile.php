<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/** URL absolut untuk file di disk `public` (upload lama ada di `assets/*`). */
class PublicFile
{
    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        return (string) Storage::disk('public')->url($path);
    }
}
