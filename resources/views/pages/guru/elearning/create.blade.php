@extends('layouts.guru')

@section('title')
    Dashboard E-Learning
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Tambah E-Learning Baru</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li> {{ $error }} </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('elearning.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="users_id" value="{{ Auth::user()->id }}">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12 col-lg-6 mb-3">
                                <div class="form-group">
                                <label for="title" class="mb-2"
                                    >Judul Materi</label
                                >
                                <input type="text" name="judul_materi" class="form-control" required/>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="courses_id" class="mb-2">Mata Pelajaran</label>
                                    <select name="courses_id"
                                        class="form-select"
                                        aria-label="Default select example"
                                    >
                                        <option selected>Pilih Mata Pelajaran</option>
                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="class" class="mb-2">Kelas</label>
                                    <select name="class"
                                        class="form-select"
                                        aria-label="Default select example"
                                    >
                                        <option selected>Pilih Kelas</option>
                                        <option value="10">10</option>
                                        <option value="11">11</option>
                                        <option value="12">12</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="competencies_id" class="mb-2">Jurusan</label>
                                    <select name="competencies_id"
                                        class="form-select"
                                        aria-label="Default select example"
                                    >
                                        <option selected>Pilih Jurusan</option>
                                        @foreach ($competencies as $competency)
                                            <option value="{{ $competency->id }}">{{ $competency->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="document" class="mb-2">Dokumen</label>
                                    <div class="">
                                        <input
                                        type="file"
                                        name="document"
                                        class="form-control"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col text-end">
                                <button type="submit" class="btn btn-primary">
                                 Simpan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>    
            </form>
        </div>
    </div>
@endsection

@push('addon-script')
    <script>
      function thisFileUpload() {
        document.getElementById("file").click();
      }
    </script>
@endpush