@extends('layouts.dashboard')

@section('title')
    Dashboard Informasi Umum
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Informasi Umum</h3>
            <div class="row mt-4">
            @foreach ($speeches as $speech)
              <div class="col-12 col-md-6 col-lg-4 mb-3">
                <a href="{{ route('dashboard-sambutan-detail', $speech->id) }}" class="card card-sarana-img d-block">
                <div class="card-body">
                    <div class="product-title mb-0">Sambutan Kepala Sekolah</div>
                </div>
                </a>
              </div>
            @endforeach
            @foreach ($visions as $vision)
              <div class="col-12 col-md-6 col-lg-4 mb-3">
                <a href="{{ route('dashboard-visi-detail', $vision->id) }}" class="card card-sarana-img d-block">
                <div class="card-body">
                    <div class="product-title mb-0">Visi Misi</div>
                </div>
                </a>
              </div>
            @endforeach
            @foreach ($rules as $rule)
              <div class="col-12 col-md-6 col-lg-4 mb-3">
                <a href="{{ route('dashboard-tata-tertib-detail', $rule->id) }}" class="card card-sarana-img d-block">
                <div class="card-body">
                    <div class="product-title mb-0">Tata Tertib</div>
                </div>
                </a>
              </div>
            @endforeach
            @foreach ($total_students as $total_student)
              <div class="col-12 col-md-6 col-lg-4 mb-3">
                <a href="{{ route('dashboard-statistik-detail', $total_student->id) }}" class="card card-sarana-img d-block">
                <div class="card-body">
                    <div class="product-title mb-0">Statistik Siswa</div>
                </div>
                </a>
              </div>
            @endforeach
            </div>
        </div>
    </div>
@endsection