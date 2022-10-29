@extends('layouts.app')

@section('title')
    Detail Informasi Sekolah
@endsection

@section('content')
    <div class="page-content" style="min-height: 80vh;">
        <section class="section-detail-informasi">
            <div class="container-fluid background-judul-halaman">
                <div class="text-center">
                    <div class="judul-halaman py-4">
                    <h3>{{ $informations->title }}</h3>
                    <p style="margin-bottom: 0; color: #ffa600;">{{ showDateTime($informations->created_at, 'd F Y') }}</p>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                        <div class="col-sm-12 col-md-8 mb-3">
                            <p class="text-content" style="margin-top: 0;">
                                {!! $informations->description !!}
                            </p>
                            @if ($informations->document != null)
                                <a href="{{ asset('storage/' . $informations->document) }}">
                                <div class="d-grid">
                                    <button class="btn-secondary">Download Dokumen</button>
                                </div>
                            </a>
                            @else
                                
                            @endif
                        </div>
                    <div class="col-sm-12 col-md-4">
                        <div class="card">
                            <div class="card-header">Informasi Terbaru Lainnya</div>
                            <ul class="list-group list-group-flush">
                                @foreach ($items as $item)
                                    <a href="{{ route('detail-informasi', [$item->id, Str::slug($item->title)]) }}">
                                        <li class="list-group-item">{{ $item->title }}</li>
                                    </a>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection