<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Daftar guru/TAS publik dari SIM sekolah (`services.sim.employee_list_url`), di-cache 10 menit.
 * Bila API gagal, dipakai respons sukses terakhir; bila belum pernah sukses, mengembalikan null
 * agar pemanggil memakai data akun lokal.
 */
class SimEmployeeDirectory
{
    public const CACHE_KEY = 'public.sim-employee-directory';

    /** @var array<string, string> kunci internal → kode `kelompok` di SIM */
    public const GROUPS = ['guru' => 'GURU', 'tas' => 'TAS'];

    /** @return list<array{id: int, name: string, nip: string|null, status_pegawai: string|null, avatar_url: string|null}>|null */
    public static function get(string $group): ?array
    {
        $key = self::CACHE_KEY.".{$group}";

        return Cache::remember($key, now()->addMinutes(10), function () use ($group, $key) {
            $fresh = self::fromApi($group);
            if ($fresh !== null) {
                Cache::forever("{$key}.last-good", $fresh);

                return $fresh;
            }

            return Cache::get("{$key}.last-good");
        });
    }

    public static function forget(): void
    {
        foreach (array_keys(self::GROUPS) as $group) {
            Cache::forget(self::CACHE_KEY.".{$group}");
        }
    }

    private static function fromApi(string $group): ?array
    {
        $url = config('services.sim.employee_list_url');
        if (blank($url) || ! isset(self::GROUPS[$group])) {
            return null;
        }

        $json = SimApi::get($url.(str_contains($url, '?') ? '&' : '?').'kelompok='.self::GROUPS[$group], "daftar {$group}");
        if ($json === null) {
            return null;
        }

        if (! is_array($json['data'] ?? null) || ($json['kelompok'] ?? null) !== self::GROUPS[$group]) {
            Log::warning("Daftar {$group} SIM: format respons tidak dikenal.");

            return null;
        }

        $showNip = ($json['tampilkan_nip'] ?? true) !== false;
        $people = [];
        foreach ($json['data'] as $row) {
            $name = trim((string) ($row['nama'] ?? ''));
            if ($name === '') {
                continue;
            }
            $people[] = [
                'name' => $name,
                'nip' => $showNip && filled($row['nip'] ?? null) ? (string) $row['nip'] : null,
                'status_pegawai' => filled($row['status'] ?? null) ? (string) $row['status'] : null,
                'avatar_url' => self::photoUrl($row['foto'] ?? null),
            ];
        }

        usort($people, fn (array $a, array $b) => strnatcasecmp($a['name'], $b['name']));

        return array_map(fn (array $p, int $i) => ['id' => $i + 1, ...$p], $people, array_keys($people));
    }

    /** Hanya URL http(s) yang diteruskan ke browser. */
    private static function photoUrl(mixed $url): ?string
    {
        return is_string($url) && filter_var($url, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $url) ? $url : null;
    }
}
