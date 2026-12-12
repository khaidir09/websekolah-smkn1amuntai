<?php

namespace App\Http\Controllers\Api\Public;

use App\Enums\Role;
use App\Http\Controllers\Api\Public\Concerns\PaginatesRequests;
use App\Http\Resources\Public\EmployeeResource;
use App\Models\User;
use App\Support\SimEmployeeDirectory;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Tenaga pendidik dan tenaga administrasi. Hanya nama, NIP, status kepegawaian, dan foto.
 * Diambil dari SIM sekolah; bila SIM belum pernah tersedia, dari akun lokal berperan guru/tas.
 */
class EmployeeController
{
    use PaginatesRequests;

    /** Tenaga pendidik (dari SIM sekolah; cadangan: peran `guru`). Cari nama dengan `?search=`. */
    #[QueryParameter('per_page', 'Jumlah item per halaman (1–50).', type: 'int', default: 10)]
    #[QueryParameter('search', 'Cari berdasarkan nama.', type: 'string')]
    public function teachers(Request $request): AnonymousResourceCollection
    {
        $people = SimEmployeeDirectory::get('guru');

        return $people === null ? $this->list($request, Role::Guru) : $this->listFromSim($request, $people);
    }

    /** Tenaga administrasi sekolah (dari SIM sekolah; cadangan: peran `tas`). Cari nama dengan `?search=`. */
    #[QueryParameter('per_page', 'Jumlah item per halaman (1–50).', type: 'int', default: 10)]
    #[QueryParameter('search', 'Cari berdasarkan nama.', type: 'string')]
    public function staff(Request $request): AnonymousResourceCollection
    {
        $people = SimEmployeeDirectory::get('tas');

        return $people === null ? $this->list($request, Role::Tas) : $this->listFromSim($request, $people);
    }

    /** @param  list<array{id: int, name: string, nip: string|null, status_pegawai: string|null, avatar_url: string|null}>  $people */
    private function listFromSim(Request $request, array $people): AnonymousResourceCollection
    {
        $search = $this->search($request);
        $matches = collect($people)
            ->filter(fn (array $p) => $search === '' || Str::contains($p['name'], $search, ignoreCase: true))
            ->values();

        $perPage = $this->perPage($request, 10);
        $page = LengthAwarePaginator::resolveCurrentPage();

        return JsonResource::collection(new LengthAwarePaginator(
            $matches->forPage($page, $perPage)->values(),
            $matches->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()],
        ));
    }

    private function search(Request $request): string
    {
        $request->validate(['search' => ['sometimes', 'nullable', 'string', 'max:100']]);

        return trim((string) $request->input('search'));
    }

    private function list(Request $request, Role $role): AnonymousResourceCollection
    {
        $search = $this->search($request);

        return EmployeeResource::collection(
            User::query()->role($role)
                ->when($search !== '', fn ($q) => $q->where('name', 'like', '%'.addcslashes($search, '%_\\').'%'))
                ->orderBy('name')->orderBy('id')
                ->paginate($this->perPage($request, 10))
                ->withQueryString(),
        );
    }
}
