@extends('layouts.app')

@section('title')
    List Galeri Video
@endsection

@section('content')
    <div class="page-content">
      <section class="section-galeri-video-detail">
        <div class="container-fluid background-judul-halaman">
          <div class="text-center">
            <div class="judul-halaman py-4">
              <h3>List Galeri Video</h3>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="row">
            @foreach ($video_items as $item)
              <div class="col-12 col-lg-6 mb-4">
                <div class="card">
                  <iframe height="345" src="{{ $item->videos }}" class="card-img-top" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                  <div class="card-body">
                    <h6 class="card-text">{{ $item->name }}</h6>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    </div>
@endsection