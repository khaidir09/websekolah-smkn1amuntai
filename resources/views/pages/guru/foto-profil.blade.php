@extends('layouts.guru')

@section('title')
    Dashboard Foto Profil
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-3">Foto Profil</h3>
            <div class="row mt-4">
                <div class="col-12">
                    <form
                        action="{{ route('dashboard-foto-profil-update', 'dashboard-foto-profil') }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="mt-2">
                                                @if(Auth::user()->avatar != null)
                                                    <img
                                                        src="{{Storage::url(Auth::user()->avatar)}}"
                                                        class="photo-profile rounded-circle"
                                                    />
                                                    @else
                                                    <img
                                                        src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}"
                                                        class="photo-profile rounded-circle"
                                                    />
                                                @endif
                                                <input
                                                    type="file"
                                                    name="photo"
                                                    accept="image/jpeg,image/png,image/webp"
                                                    class="form-control mt-3 @error('photo') is-invalid @enderror"
                                                />
                                                @error('photo')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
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
@endpush