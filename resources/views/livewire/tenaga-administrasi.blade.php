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
                @foreach ($staffs as $staff)
                    <tr>
                        <th scope="row">
                            @if ($staff->avatar != null)
                                <img src="{{ Storage::url($staff->avatar) }}" alt="" class="rounded" style="height: 200px; width: 200px;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ $staff->name }}"
                                class="rounded" style="height: 200px; width: 200px;">
                            @endif
                        </th>
                        <td>{{ $staff->name }}</td>

                        <td>
                            @if ($staff->nip != null)
                                {{ $staff->nip }}
                            @else
                                Belum memiliki NIP
                            @endif
                        </td>
                        
                        <td>{{ $staff->status_pegawai }}</td>
                        
                        <td>
                            @if ($staff->address != null)
                                {{ $staff->address }}
                            @else
                                Data kosong
                            @endif
                        </td>
                        
                        <td>
                            @if (Auth::user())
                                @if ($staff->phone_number != null)
                                    {{ $staff->phone_number }}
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

    {{ $staffs->links('pagination::bootstrap-4') }}

</div>