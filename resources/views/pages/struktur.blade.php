@extends('layouts.app')

@section('title')
    Struktur Organisasi Sekolah
@endsection

@section('content')
    <div class="page-content">
      <section class="section-struktur">
        <div class="container-fluid background-judul-halaman">
            <div class="text-center">
                <div class="judul-halaman py-4">
                <h3>Struktur Organisasi Sekolah</h3>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                @foreach ($struktur as $item)
                    <div class="col-12 col-lg-6 col-xl-4 mb-3">
                        <div class="card mb-3">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    @if ($item->user->avatar != null)
                                        <img src="{{ asset('storage/' . $item->user->avatar) }}" class="img-fluid rounded-start" alt="...">
                                    @else
                                        <img src="{{ url('images/default-img-user.png') }}" class="img-fluid rounded-start" alt="...">
                                    @endif
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $item->jabatan }}</h5>
                                        <p class="card-text">{{ $item->user->name }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
      </section>
    </div>
@endsection