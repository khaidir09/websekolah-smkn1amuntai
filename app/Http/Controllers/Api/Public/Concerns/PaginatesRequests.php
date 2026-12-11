<?php

namespace App\Http\Controllers\Api\Public\Concerns;

use Illuminate\Http\Request;

trait PaginatesRequests
{
    /** `?per_page=` dibatasi 1–50 agar list tidak bisa dipakai untuk menarik seluruh tabel sekaligus. */
    protected function perPage(Request $request, int $default): int
    {
        return max(1, min(50, $request->integer('per_page') ?: $default));
    }
}
