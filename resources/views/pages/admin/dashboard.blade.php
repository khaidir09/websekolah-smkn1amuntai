@extends('layouts.dashboard')

@section('title')
    Dashboard SMK Negeri 1 Amuntai
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="p-3 bg-white shadow-sm d-flex align-items-center rounded">
                    <div>
                    <h3 class="title-blue">{{ $pengguna }}</h3>
                    <p class="fs-5 mb-0">Pengguna</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="p-3 bg-white shadow-sm d-flex align-items-center rounded">
                    <div>
                    <h3 class="title-blue">{{ $guru }}</h3>
                    <p class="fs-5 mb-0">Guru</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="p-3 bg-white shadow-sm d-flex align-items-center rounded">
                    <div>
                        <h3 class="title-blue">{{ $tas }}</h3>
                    <p class="fs-5 mb-0">Tenaga Administrasi</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="p-3 bg-white shadow-sm d-flex align-items-center rounded">
                    <div>
                    <h3 class="title-blue">{{ $elearning }}</h3>
                    <p class="fs-5 mb-0">E-Learning</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="p-3 bg-white shadow-sm d-flex align-items-center rounded">
                    <div>
                    <h3 class="title-blue">{{ $ekskul }}</h3>
                    <p class="fs-5 mb-0">Ekstrakurikuler</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="p-3 bg-white shadow-sm d-flex align-items-center rounded">
                    <div>
                    <h3 class="title-blue">{{ $informasi }}</h3>
                    <p class="fs-5 mb-0">Informasi</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="p-3 bg-white shadow-sm d-flex align-items-center rounded">
                    <div>
                    <h3 class="title-blue">{{ $berita }}</h3>
                    <p class="fs-5 mb-0">Berita</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="p-3 bg-white shadow-sm d-flex align-items-center rounded">
                    <div>
                    <h3 class="title-blue">{{ $prestasi }}</h3>
                    <p class="fs-5 mb-0">Prestasi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection