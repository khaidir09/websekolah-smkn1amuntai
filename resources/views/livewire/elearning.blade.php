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
                    <th scope="col">Judul Materi</th>
                    <th scope="col">Guru</th>
                    <th scope="col">Kelas</th>
                    <th scope="col">Jurusan</th>
                    <th scope="col">Tanggal Posting</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-light">
                @foreach ($elearnings as $elearning)
                    <tr>
                        <th scope="row">
                            {{ {{ $elearning->judul_materi }} }}
                        </th>
                        <td>{{ $elearning->user->name }}</td>
                        <td>{{ $elearning->class }}</td>
                        <td>{{ $elearning->competecy->name }}</td>
                        <td>{{ $elearning->created_at }}</td>
                        <td>{{ $elearning->document }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    

    {{ $elearnings->links('pagination::bootstrap-4') }}

</div>