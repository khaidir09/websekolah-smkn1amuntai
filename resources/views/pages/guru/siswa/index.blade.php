@extends('layouts.guru')

@section('title')
    Dashboard Siswa
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">List Siswa</h3>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover scroll-horizontal-vertical w-100" id="crudTable">
                            <thead>
                                <tr>
                                    <th>Foto</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Nomor HP</th>
                                    <th>NISN</th>
                                    <th>Alamat</th>
                                    <th>Pemilik KIP</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('addon-script')
    <script>
        $(document).ready( function () {
            var datatable = $('#crudTable').DataTable({
                processing: true,
                serverSide: true,
                ordering: true,
                ajax: {
                    url: '{!! route('siswa-kelas.index') !!}',
                },
                columns: [
                    { data: 'avatar', name: 'avatar' },
                    { data: 'name', name: 'name' },
                    { data: 'classroom.name', name: 'classroom.name' },
                    { data: 'phone_number', name: 'phone_number' },
                    { data: 'nisn', name: 'nisn' },
                    { data: 'address', name: 'address' },
                    { data: 'kip_owner', name: 'kip_owner' },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searcable: false,
                        width: '15%'
                    },
                ]
            });
        });
    </script>
@endpush