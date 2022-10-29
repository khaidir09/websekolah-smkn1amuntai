@extends('layouts.app')

@section('title')
    Halaman Download
@endsection

@section('content')
    <div class="page-content" style="min-height: 80vh;">
      <section class="section-download">
        <div class="container-fluid background-judul-halaman">
            <div class="text-center">
                <div class="judul-halaman py-4">
                <h3>Halaman Download</h3>
                </div>
            </div>
        </div>
        <div class="container">
          <div class="row justify-content-center">
            @foreach ($downloads as $download)
                <div class="col-12 col-lg-10 mb-4">
                  <a href="{{ asset('storage/' . $download->document) }}">
                    <div class="card">
                      <div class="card-body">
                        <div class="row">
                          <div class="col-12 col-md-10 align-self-center">
                              <h5>{{ $download->name }}</h5>
                          </div>
                          <div class="col-12 col-md-2 text-end d-none d-md-block">
                            <img src="{{ url('images/download.svg') }}" alt="">
                          </div>                        
                        </div>
                      </div>
                    </div>
                  </a>
                </div>
            @endforeach
          </div>
        </div>
      </section>
    </div>
@endsection