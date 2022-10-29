@extends('layouts.app')

@section('title')
    Detail E-Learning
@endsection

@push('addon-style')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.0/css/dataTables.bootstrap5.min.css"/>    
@endpush

@section('content')
    <div class="page-content" style="min-height: 80vh;">
        <section class="section-detail-elearning">
            <div class="container-fluid background-judul-halaman">
                <div class="text-center">
                    <div class="judul-halaman py-4">
                    <h3>Detail E-Learning</h3>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table table-hover scroll-horizontal-vertical w-100" id="crudTable">
                                        <thead class="table-orange">
                                            <tr>
                                                <th>Judul Materi</th>
                                                <th>Guru</th>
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
            </div>
        </section>
    </div>
@endsection

@push('addon-script')
    <script  src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.12.0/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.12.0/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready( function () {
            var datatable = $('#crudTable').DataTable({
                processing: true,
                serverSide: true,
                ordering: true,
                ajax: {
                    url: '{!! url()->current() !!}',
                },
                columns: [
                    { data: 'judul_materi', name: 'judul_materi' },
                    { data: 'user.name', name: 'user.name' },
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