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
            <form action="{{ route('dashboard-sarana-update', $facilities->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                        <div class="col-12">
                            <div class="form-group">
                            <label for="name" class="mb-2"
                                >Nama Sarana & Prasarana</label
                            >
                            <input type="text" name="name" class="form-control" value="{{ $facilities->name }}"/>
                            </div>
                        </div>
                        </div>
                        <div class="row mb-3">
                        <div class="col-12">
                            <div class="form-group">
                            <label for="description" class="mb-2">Deskripsi</label>
                            <textarea name="description" id="editor">{!! $facilities->description !!}</textarea>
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
        <div class="row g-3 my-2">
            <div class="card">
            <div class="card-body">
                <div class="row">
                    @foreach ($facilities->galleries as $gallery)
                    <div class="col-md-4 mb-3">
                        <div class="gallery-container">
                            <img src="{{ asset('storage/' . $gallery->photos ?? '') }}" alt="" class="w-100" style="border-radius: 12px;" />
                            <form action="{{ route('dashboard-sarana-gallery-delete', $gallery->id) }}" method="POST" onsubmit="return confirm('Hapus gambar?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-gallery border-0 bg-transparent p-0">
                                    <img src="/images/icon-delete.svg" alt="" />
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach

                    <div class="col-12">
                        <form
                        action="{{ route('dashboard-sarana-gallery-upload') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        >
                            @csrf
                            <input type="hidden" name="facilities_id" value="{{ $facilities->id }}" />
                            <input
                                type="file"
                                name="photos"
                                id="file"
                                style="display: none"
                                onchange="form.submit()"
                            />
                            <button
                                type="button"
                                class="btn btn-secondary btn-block w-100 mt-3"
                                onclick="thisFileUpload()"
                            >
                                Tambah Foto
                            </button>
                        </form>
                        <form action="{{ route('dashboard-sarana-delete-all', $facilities->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-hapus btn-block w-100 mt-3">
                                Hapus Sarana
                            </button>
                        </form>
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