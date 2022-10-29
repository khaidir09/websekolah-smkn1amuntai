@extends('layouts.guru')

@section('title')
    Dashboard E-Learning
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Edit E-Learning</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li> {{ $error }} </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('elearning.update', $item->id) }}" method="post" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12 col-lg-6 mb-3">
                                <div class="form-group">
                                <label for="title" class="mb-2"
                                    >Judul Materi</label
                                >
                                <input type="text" name="judul_materi" class="form-control" value="{{ $item->judul_materi }}"/>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="courses_id" class="mb-2">Mata Pelajaran</label>
                                    <select name="courses_id"
                                        class="form-select"
                                        aria-label="Default select example"
                                    >
                                        <option value="{{ $item->courses_id }}" selected>{{ $item->course->name }}</option>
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
                                        <option value="{{ $item->class }}" selected>{{ $item->class }}</option>
                                        <option value="10">10</option>
                                        <option value="11">11</option>
                                        <option value="12">12</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="competency" class="mb-2">Jurusan</label>
                                    <select name="competencies_id"
                                        class="form-select"
                                        aria-label="Default select example"
                                    >
                                        <option value="{{ $item->competencies_id }}" selected>{{ $item->competency->name }}</option>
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
                                        value="{{ $item->document }}"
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