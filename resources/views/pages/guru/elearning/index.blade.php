@extends('layouts.guru')

@section('title')
    Dashboard Elearning
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">List Elearning</h3>
            <div class="card">
                <div class="card-body">
                    <a href="{{ route('elearning.create') }}" class="btn btn-primary mb-3">
                        + Tambah Elearning Baru
                    </a>
                    <div class="table-responsive">
                        <table class="table table-hover scroll-horizontal-vertical w-100" id="crudTable">
                            <thead>
                                <tr>
                                    <th>Judul Materi</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Kelas</th>
                                    <th>Jurusan</th>
                                    <th>Tanggal Posting</th>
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
                    url: '{!! route('elearning.index') !!}',
                },
                columns: [
                    { data: 'judul_materi', name: 'judul_materi' },
                    { data: 'course.name', name: 'course.name' },
                    { data: 'class', name: 'class' },
                    { data: 'competency.name', name: 'competency.name' },
                    { data: 'created_at', name: 'created_at' },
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