<?php

namespace App\Support;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Jumlah guru dan TAS per status kepegawaian untuk beranda, di-cache 10 menit.
 *
 * Sumber utama: API statistik GTK publik SIM (`services.sim.employee_stats_url`). Bila API gagal,
 * dipakai respons sukses terakhir; bila belum pernah sukses, dihitung dari akun guru/TAS lokal
 * dengan satu query agregat (peran × status_pegawai).
 */
class EmployeeStats
{
    public const CACHE_KEY = 'public.employee-stats';

    public const LAST_GOOD_KEY = 'public.employee-stats.last-good';

    /** Kode `kelompok` di SIM → kunci respons beranda. */
    private const GROUPS = ['GURU' => 'guru', 'TAS' => 'tas'];

    /** Status yang selalu tampil di beranda walaupun jumlahnya 0 (sama dengan halaman lama). */
    public const KNOWN_STATUSES = ['PNS', 'PPPK', 'Kontrak Provinsi', 'Honor Sekolah'];

    /** @return array{guru: array{total: int, by_status: array<string, int>}, tas: array{total: int, by_status: array<string, int>}} */
    public static function get(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), function () {
            $fresh = self::fromApi();
            if ($fresh !== null) {
                Cache::forever(self::LAST_GOOD_KEY, $fresh);

                return $fresh;
            }

            return Cache::get(self::LAST_GOOD_KEY) ?? self::compute();
        });
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** @return array{guru: array{total: int, by_status: array<string, int>}, tas: array{total: int, by_status: array<string, int>}}|null */
    private static function fromApi(): ?array
    {
        $json = SimApi::get(config('services.sim.employee_stats_url'), 'GTK');
        if ($json === null) {
            return null;
        }

        $result = [];
        foreach (is_array($json['kelompok'] ?? null) ? $json['kelompok'] : [] as $group) {
            $key = self::GROUPS[$group['kelompok'] ?? null] ?? null;
            if ($key === null) {
                continue;
            }
            $byStatus = [];
            foreach (is_array($group['status'] ?? null) ? $group['status'] : [] as $status) {
                $label = (string) ($status['label'] ?? $status['kode'] ?? '');
                if ($label !== '') {
                    $byStatus[$label] = ($byStatus[$label] ?? 0) + (int) ($status['total'] ?? 0);
                }
            }
            $result[$key] = ['total' => (int) ($group['total'] ?? array_sum($byStatus)), 'by_status' => $byStatus];
        }

        if (! isset($result['guru'], $result['tas'])) {
            Log::warning('Statistik GTK SIM: format respons tidak dikenal.');

            return null;
        }

        return ['guru' => $result['guru'], 'tas' => $result['tas']];
    }

    /** @return array{guru: array{total: int, by_status: array<string, int>}, tas: array{total: int, by_status: array<string, int>}} */
    private static function compute(): array
    {
        $tables = config('permission.table_names');

        $rows = DB::table('users')
            ->join($tables['model_has_roles'].' as mhr', function ($join) {
                $join->on('mhr.model_id', '=', 'users.id')->where('mhr.model_type', (new User)->getMorphClass());
            })
            ->join($tables['roles'].' as r', 'r.id', '=', 'mhr.role_id')
            ->whereIn('r.name', [Role::Guru->value, Role::Tas->value])
            ->whereNull('users.deleted_at')
            ->groupBy('r.name', 'users.status_pegawai')
            ->select('r.name as role', 'users.status_pegawai', DB::raw('COUNT(*) as total'))
            ->get();

        $result = [];
        foreach (['guru' => Role::Guru, 'tas' => Role::Tas] as $key => $role) {
            $byStatus = array_fill_keys(self::KNOWN_STATUSES, 0);
            foreach ($rows->where('role', $role->value) as $row) {
                $status = blank($row->status_pegawai) ? 'Lainnya' : $row->status_pegawai;
                $byStatus[$status] = ($byStatus[$status] ?? 0) + (int) $row->total;
            }
            $result[$key] = ['total' => array_sum($byStatus), 'by_status' => $byStatus];
        }

        return $result;
    }
}
