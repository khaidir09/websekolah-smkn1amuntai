@extends('layouts.dashboard')

@section('title')
    Dashboard Sambutan Kepala Sekolah
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Sambutan Kepala Sekolah</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li> {{ $error }} </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('dashboard-sambutan-update', $speeches->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                <label for="sambutan" class="mb-2">Teks Sambutan</label>
                                <textarea name="sambutan" id="editor">{!! $speeches->sambutan !!}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12 col-lg-6">
                                <div class="form-group">
                                <label for="photo" class="mb-2">Gambar</label>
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