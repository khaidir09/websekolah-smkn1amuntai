<?php

namespace App\Http\Resources\Public\Concerns;

/** Resource yang sama dipakai untuk list (ringkas) dan detail (dengan isi HTML). */
trait HasDetailMode
{
    protected bool $detail = false;

    public function asDetail(): static
    {
        $this->detail = true;

        return $this;
    }

    protected function detail(): bool
    {
        return $this->detail;
    }
}
