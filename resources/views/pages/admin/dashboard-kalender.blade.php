@extends('layouts.dashboard')

@section('title')
    Dashboard Jam Sekolah & Kalender Akademik
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Jam Sekolah & Kalender Akademik</h3>
            <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                <div class="col-md-12 col-lg-6">
                    <div class="form-group">
                    <label for="name" class="mb-2">Kalender Akademik</label>
                    <div class="">
                        <input
                        type="file"
                        name="photo"
                        class="form-control"
                        />
                    </div>
                    </div>
                </div>
                </div>
                <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                    <label for="name" class="mb-2">Jam Sekolah</label>
                    <textarea name="teks-sambutan" id="editor"></textarea>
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