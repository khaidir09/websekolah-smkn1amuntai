<div class="container">
    <div class="row mb-3">
        <div class="col"></div>
        <div class="col-12 col-md-3">
            <input wire:model="search" type="text" class="form-control form-control-sm"
            placeholder="Cari">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover scroll-horizontal-vertical w-100">
            <thead class="table-orange">
                <tr>
                    <th scope="col">Foto</th>
                    <th scope="col">Nama</th>
                    <th scope="col">NIP</th>
                    <th scope="col">Status</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">Nomor HP</th>
                </tr>
            </thead>
            <tbody class="table-light">
                @foreach ($teachers as $teacher)
                    <tr>
                        <th scope="row">
                            @if ($teacher->avatar != null)
                                <img src="{{ Storage::url($teacher->avatar) }}" alt="" class="rounded img-user" style="height: 200px; width: 200px;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ $teacher->name }}"
                                class="rounded img-user" style="height: 200px; width: 200px;">
                            @endif
                        </th>
                        <td>{{ $teacher->name }}</td>
                        <td>
                            @if ($teacher->nip != null)
                                {{ $teacher->nip }}
                            @else
                                Belum memiliki NIP
                            @endif
                        </td>
                        <td>{{ $teacher->status_pegawai }}</td>
                        <td>
                            @if ($teacher->address != null)
                                {{ $teacher->address }}
                            @else
                                Data kosong
                            @endif
                        </td>
                        <td>
                            @if (Auth::user())
                                @if ($teacher->phone_number != null)
                                    {{ $teacher->phone_number }}
                                @else
                                    Data kosong
                                @endif
                            @else
                                Silahkan masuk/login terlebih dahulu untuk melihat informasi ini
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    

    {{ $teachers->links('pagination::bootstrap-4') }}

</div>