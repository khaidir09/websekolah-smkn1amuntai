<?php

namespace App\Support;

use App\Models\TotalStudent;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Jumlah peserta didik aktif per tingkat dan jurusan untuk beranda.
 *
 * Sumber utama: API statistik publik SIM (`services.sim.student_stats_url`), di-cache 10 menit.
 * Bila API gagal, dipakai respons sukses terakhir; bila belum pernah sukses, dipakai isian manual
 * di panel admin (Statistik Siswa / tabel `total_students`).
 */
class StudentStats
{
    public const CACHE_KEY = 'public.student-stats';

    public const LAST_GOOD_KEY = 'public.student-stats.last-good';

    /** Label tampilan untuk kode jurusan dari SIM; kode lain ditampilkan apa adanya. */
    public const API_LABELS = ['TF' => 'Tek. Farmasi', 'BD' => 'Bisnis Digital', 'MP' => 'Manajemen Perkantoran'];

    /** Label isian manual lama per tingkat (kelas X sudah memakai nama kurikulum baru). */
    private const MANUAL_LABELS = [
        'x' => ['mm' => 'DKV', 'tkj' => 'TJKT', 'bdp' => 'Bisnis Digital', 'otkp' => 'MPLB', 'akl' => 'AKT', 'fkk' => 'Tek. Farmasi'],
        'xi' => ['mm' => 'Multimedia', 'tkj' => 'TKJ', 'bdp' => 'BDP', 'otkp' => 'OTKP', 'akl' => 'AKL', 'fkk' => 'FKK'],
        'xii' => ['mm' => 'Multimedia', 'tkj' => 'TKJ', 'bdp' => 'BDP', 'otkp' => 'OTKP', 'akl' => 'AKL', 'fkk' => 'FKK'],
    ];

    /** @return array{total: int, updated_at: string|null, grades: list<array{grade: string, total: int, majors: list<array{label: string, total: int}>}>}|null */
    public static function get(): ?array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), function () {
            $fresh = self::fromApi();
            if ($fresh !== null) {
                Cache::forever(self::LAST_GOOD_KEY, $fresh);

                return $fresh;
            }

            return Cache::get(self::LAST_GOOD_KEY) ?? self::fromManual();
        });
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    private static function fromApi(): ?array
    {
        $url = config('services.sim.student_stats_url');
        if (blank($url)) {
            return null;
        }

        try {
            $json = Http::timeout(5)->connectTimeout(3)->acceptJson()->get($url)->throw()->json();
        } catch (Throwable $e) {
            Log::warning('Statistik siswa SIM gagal diambil: '.$e->getMessage());

            return null;
        }

        if (! is_array($json['tingkat'] ?? null)) {
            Log::warning('Statistik siswa SIM: format respons tidak dikenal.');

            return null;
        }

        $grades = [];
        foreach ($json['tingkat'] as $tingkat) {
            if (! is_array($tingkat) || ! is_string($tingkat['tingkat'] ?? null)) {
                continue;
            }
            $majors = [];
            foreach (is_array($tingkat['jurusan'] ?? null) ? $tingkat['jurusan'] : [] as $jurusan) {
                $code = (string) ($jurusan['kode'] ?? '');
                if ($code === '') {
                    continue;
                }
                $majors[] = ['label' => self::API_LABELS[$code] ?? $code, 'total' => (int) ($jurusan['total'] ?? 0)];
            }
            $grades[] = ['grade' => $tingkat['tingkat'], 'total' => (int) ($tingkat['total'] ?? array_sum(array_column($majors, 'total'))), 'majors' => $majors];
        }

        if ($grades === []) {
            return null;
        }

        return [
            'total' => (int) ($json['total'] ?? array_sum(array_column($grades, 'total'))),
            'updated_at' => is_string($json['diperbarui'] ?? null) ? $json['diperbarui'] : null,
            'grades' => $grades,
        ];
    }

    private static function fromManual(): ?array
    {
        $row = TotalStudent::query()->orderBy('id')->first();
        if ($row === null) {
            return null;
        }

        $grades = [];
        foreach (self::MANUAL_LABELS as $grade => $labels) {
            $majors = [];
            foreach ($labels as $major => $label) {
                $majors[] = ['label' => $label, 'total' => (int) $row->getAttribute("{$grade}_{$major}")];
            }
            $grades[] = ['grade' => strtoupper($grade), 'total' => array_sum(array_column($majors, 'total')), 'majors' => $majors];
        }

        return ['total' => array_sum(array_column($grades, 'total')), 'updated_at' => null, 'grades' => $grades];
    }
}
