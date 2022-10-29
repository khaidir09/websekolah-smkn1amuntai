@extends('layouts.dashboard')

@section('title')
    Dashboard Sarana & Prasarana
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Sarana & Prasarana Sekolah</h3>
            <div class="row mt-4">
                @foreach ($facilities as $facility)
                    <div class="col-12 col-md-6 col-lg-4 mb-3">
                        <a href="{{ route('dashboard-sarana-details', $facility->id) }}" class="card card-sarana-img d-block">
                        <div class="card-body">
                            <img src="{{ asset('storage/' . $facility->galleries->first()->photos ?? '') }}" alt="" class="w-100 mb-2" />
                            <div class="product-title mb-0">
                            {{ $facility->name }}
                            </div>
                        </div>
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="row mt-3">
                <div class="col text-end">
                    <a href="{{ route('dashboard-sarana-create') }}" class="btn btn-primary">
                    Tambah
                    </a>
                </div>
            </div>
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