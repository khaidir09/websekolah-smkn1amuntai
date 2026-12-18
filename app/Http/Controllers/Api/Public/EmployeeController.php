<?php

namespace App\Http\Controllers\Api\Public;

use App\Enums\Role;
use App\Http\Controllers\Api\Public\Concerns\PaginatesRequests;
use App\Http\Resources\Public\EmployeeResource;
use App\Models\User;
use Dedoc\Scramble\Attributes\QueryParameter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** Tenaga pendidik dan tenaga administrasi. Hanya nama, NIP, status kepegawaian, dan foto. */
class EmployeeController
{
    use PaginatesRequests;

    /** Tenaga pendidik (peran `guru`). Cari nama dengan `?search=`. */
    #[QueryParameter('per_page', 'Jumlah item per halaman (1–50).', type: 'int', default: 10)]
    #[QueryParameter('search', 'Cari berdasarkan nama.', type: 'string')]
    public function teachers(Request $request): AnonymousResourceCollection
    {
        return $this->list($request, Role::Guru);
    }

    /** Tenaga administrasi sekolah (peran `tas`). Cari nama dengan `?search=`. */
    #[QueryParameter('per_page', 'Jumlah item per halaman (1–50).', type: 'int', default: 10)]
    #[QueryParameter('search', 'Cari berdasarkan nama.', type: 'string')]
    public function staff(Request $request): AnonymousResourceCollection
    {
        return $this->list($request, Role::Tas);
    }

    private function list(Request $request, Role $role): AnonymousResourceCollection
    {
        $request->validate(['search' => ['sometimes', 'nullable', 'string', 'max:100']]);
        $search = trim((string) $request->input('search'));

        return EmployeeResource::collection(
            User::query()->role($role)
                ->when($search !== '', fn ($q) => $q->where('name', 'like', '%'.addcslashes($search, '%_\\').'%'))
                ->orderBy('name')->orderBy('id')
                ->paginate($this->perPage($request, 10))
                ->withQueryString(),
        );
    }
}
