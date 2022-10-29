@extends('layouts.app')

@section('title')
    Sambutan Kepala Sekolah
@endsection

@section('content')
    <div class="page-content">
      <section class="section-sambutan">
        @foreach ($speeches as $speech)
        <div class="container-fluid background-judul-halaman">
          <div class="text-center">
            <div class="judul-halaman py-4">
              <h3>Sambutan Kepala Sekolah</h3>
            </div>
          </div>
        </div>
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-12 col-md-8 col-lg-6">
                <img
                  src="{{ asset('storage/' . $speech->photo) }}"
                  alt=""
                  srcset=""
                  class="d-block w-100"
                />
              </div>
            </div>
            <p class="text-content">
              {!! $speech->sambutan !!}
            </p>
          </div>
        @endforeach
      </section>
    </div>
@endsection