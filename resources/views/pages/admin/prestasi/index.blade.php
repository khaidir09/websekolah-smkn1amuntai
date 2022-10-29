@extends('layouts.dashboard')

@section('title')
    Dashboard Prestasi
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">List Prestasi</h3>
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('prestasi.create') }}" class="btn btn-primary mb-3">
                        + Tambah Prestasi Baru
                    </a>
                    <div class="table-responsive">
                        <table class="table table-hover scroll-horizontal-vertical w-100" id="crudTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Tingkat</th>
                                    <th>Tahun</th>
                                    <th>Gambar</th>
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
                    url: '{!! route('prestasi.index') !!}',
                },
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'name', name: 'name' },
                    { data: 'tingkat', name: 'tingkat' },
                    { data: 'year', name: 'year' },
                    { data: 'photo', name: 'photo' },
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