@extends('layouts.dashboard')

@section('title')
    Dashboard Ekstrakurikuler
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">List Ekstrakurikuler</h3>
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('ekstrakurikuler.create') }}" class="btn btn-primary mb-3">
                        + Tambah Ekstrakurikuler Baru
                    </a>
                    <div class="table-responsive">
                        <table class="table table-hover scroll-horizontal-vertical w-100" id="crudTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Ekstrakurikuler</th>
                                    <th>Mentor</th>
                                    <th>Nomor HP Mentor</th>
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
                    url: '{!! route('ekstrakurikuler.index') !!}',
                },
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'name', name: 'name' },
                    { data: 'mentor', name: 'mentor' },
                    { data: 'phone', name: 'phone' },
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