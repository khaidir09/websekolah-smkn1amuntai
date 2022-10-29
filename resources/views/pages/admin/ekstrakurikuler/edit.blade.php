@extends('layouts.dashboard')

@section('title')
    Dashboard Ekstrakurikuler
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Edit Ekstrakurikuler</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li> {{ $error }} </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('ekstrakurikuler.update', $item->id) }}" method="post" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12">
                                <div class="form-group">
                                <label for="title" class="mb-2"
                                    >Nama</label
                                >
                                <input type="text" name="name" class="form-control" required value="{{ $item->name }}"/>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                <label for="title" class="mb-2"
                                    >Mentor</label
                                >
                                <input type="text" name="mentor" class="form-control" required value="{{ $item->mentor }}"/>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                <label for="title" class="mb-2"
                                    >Nomor HP Mentor</label
                                >
                                <input type="number" name="phone" class="form-control" required value="{{ $item->phone }}"/>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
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
    <script>
      function thisFileUpload() {
        document.getElementById("file").click();
      }
    </script>
@endpush