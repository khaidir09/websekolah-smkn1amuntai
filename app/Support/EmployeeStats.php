<?php

namespace App\Support;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Jumlah guru dan TAS per status kepegawaian, dari satu query agregat (peran × status_pegawai).
 * Di-cache 10 menit karena perubahan akun tidak memicu ContentChanged.
 */
class EmployeeStats
{
    public const CACHE_KEY = 'public.employee-stats';

    /** Status yang selalu tampil di beranda walaupun jumlahnya 0 (sama dengan halaman lama). */
    public const KNOWN_STATUSES = ['PNS', 'PPPK', 'Kontrak Provinsi', 'Honor Sekolah'];

    /** @return array{guru: array{total: int, by_status: array<string, int>}, tas: array{total: int, by_status: array<string, int>}} */
    public static function get(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), self::compute(...));
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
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
