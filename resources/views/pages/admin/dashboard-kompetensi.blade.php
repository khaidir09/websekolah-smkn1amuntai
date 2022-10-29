@extends('layouts.dashboard')

@section('title')
    Dashboard Kompetensi Keahlian
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Kompetensi Keahlian</h3>
            <div class="row mt-4">
            @foreach ($competencies as $competency)
              <div class="col-12 col-md-6 col-lg-4 mb-3">
                <a href="{{ route('dashboard-kompetensi-details', $competency->id) }}" class="card card-sarana-img d-block">
                <div class="card-body">
                    <img src="{{ asset('storage/' . $competency->galleries->first()->photos ?? '') }}" alt="" class="w-100 mb-2" style="height: 250px;" />
                    <div class="product-title mb-0">{{ $competency->name }}</div>
                </div>
                </a>
              </div>
            @endforeach
            </div>
            <div class="row py-3">
                <div class="col text-end">
                    <a href="{{ route('dashboard-kompetensi-create') }}" class="btn btn-primary">
                    Tambah
                    </a>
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