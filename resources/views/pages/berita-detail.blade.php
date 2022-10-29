@extends('layouts.app')

@section('title')
    Detail Berita Sekolah
@endsection

@section('content')
    <div class="page-content">
        <section class="section-detail-berita" style="margin-top: 130px;">
            <div class="container-fluid background-judul-halaman">
                <div class="text-center">
                    <div class="judul-halaman py-4">
                    <h3>{{ $news->title }}</h3>
                    <p style="margin-bottom: 0; color: #ffa600;">{{ showDateTime($news->created_at, 'd F Y') }}</p>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 col-md-8 mb-3">
                        <img
                            src="{{ asset('storage/' . $news->photo) }}"
                            alt=""
                            class="d-block w-100"
                            style="border-radius: 8px;"
                        />
                        <p class="text-content">
                            {!! $news->description !!}
                        </p>
                        <h6>Lihat Gambar Selengkapnya di <a href="{{ $news->link_facebook }}" target="__blank" class="text-decoration-underline text-primary">Facebook SMKN1 Amuntai</a></h6>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <div class="card">
                            <div class="card-header">Berita Terbaru Lainnya</div>
                            <ul class="list-group list-group-flush">
                                @foreach ($items as $item)
                                    <a href="{{ route('detail-berita', [$item->id, Str::slug($item->title)]) }}">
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