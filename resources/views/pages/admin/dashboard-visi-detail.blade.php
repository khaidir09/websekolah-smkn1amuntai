@extends('layouts.dashboard')

@section('title')
    Dashboard Visi Misi Sekolah
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row g-3 my-2">
      <h3 class="fs-4 mb-1">Visi Misi & Tujuan Sasaran Sekolah</h3>
      @if ($errors->any())
          <div class="alert alert-danger">
              <ul>
                  @foreach ($errors->all() as $error)
                      <li> {{ $error }} </li>
                  @endforeach
              </ul>
          </div>
      @endif
      <form action="{{ route('dashboard-visi-update', $visions->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card">
          <div class="card-body">
            <div class="row mb-3">
              <div class="col-12">
                <div class="form-group">
                  <label for="name" class="mb-2">Visi</label>
                  <input type="text" name="visi" class="form-control" value="{{ $visions->visi }}"/>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-12">
                <div class="form-group">
                  <label for="name" class="mb-2">Misi</label>

                  <textarea name="misi" id="editor1">{!! $visions->misi !!}</textarea>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-12">
                <div class="form-group">
                  <label for="name" class="mb-2">Tujuan</label>

                  <textarea name="tujuan" id="editor2">{!! $visions->tujuan !!}</textarea>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label for="name" class="mb-2">Sasaran</label>

                  <textarea name="sasaran" id="editor3">{!! $visions->sasaran !!}</textarea>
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
      ClassicEditor.create(document.querySelector("#editor1"))
        .then((editor) => {
          console.log(editor);
        })
        .catch((error) => {
          console.error(error);
        });
    </script>
    <script>
      ClassicEditor.create(document.querySelector("#editor2"))
        .then((editor) => {
          console.log(editor);
        })
        .catch((error) => {
          console.error(error);
        });
    </script>
    <script>
      ClassicEditor.create(document.querySelector("#editor3"))
        .then((editor) => {
          console.log(editor);
        })
        .catch((error) => {
          console.error(error);
        });
    </script>
@endpush