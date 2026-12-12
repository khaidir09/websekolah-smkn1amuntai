<?php

namespace App\Support;

use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;

/**
 * Membersihkan HTML konten saat dikirim lewat API publik.
 * Data lama di DB belum pernah lewat cast PurifiedHtml, jadi tidak boleh dipercaya apa adanya.
 */
class PublicHtml
{
    public static function clean(?string $html): ?string
    {
        if ($html === null || $html === '') {
            return $html;
        }

        return trim((string) Purifier::clean($html, 'rich'));
    }

    /** Ringkasan teks polos untuk list dan meta description. */
    public static function excerpt(?string $html, int $limit = 160): string
    {
        $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return Str::limit(trim((string) preg_replace('/\s+/u', ' ', $text)), $limit);
    }
}
