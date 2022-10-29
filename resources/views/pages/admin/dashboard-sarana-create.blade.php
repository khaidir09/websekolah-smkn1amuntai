@extends('layouts.dashboard')

@section('title')
    Dashboard Detail Sarana & Prasarana
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Detail Sarana & Prasarana</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li> {{ $error }} </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('dashboard-sarana') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="name" class="mb-2"
                                    >Nama Sarana & Prasarana</label
                                >
                                <input type="text" name="name" class="form-control" />
                            </div>
                        </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="description" class="mb-2">Deskripsi</label>
                                    <textarea name="description" id="editor"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="mb-2">Gambar</label>
                                    <input type="file" name="photo" class="form-control" required>
                                    <p class="text-muted mt-1">
                                    Kamu dapat memilih lebih dari satu file
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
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
    
    <script src="https://cdn.ckeditor.com/ckeditor5/34.0.0/classic/ckeditor.js"></script>

    <script>
      function thisFileUpload() {
        document.getElementById("file").click();
      }
    </script>

    <script>
      ClassicEditor.create(document.querySelector("#editor"))
        .then((editor) => {
          console.log(editor);
        })
        .catch((error) => {
          console.error(error);
        });
    </script>
    
@endpush