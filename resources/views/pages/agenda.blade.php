@extends('layouts.app')

@section('title')
    Agenda Sekolah
@endsection

@section('content')
    <div class="page-content">
      <section class="section-agenda">
        <div class="container-fluid background-judul-halaman">
          <div class="text-center">
            <div class="judul-halaman py-4">
              <h3>Agenda Sekolah</h3>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="row">
            @foreach ($agendas as $item)
                <div class="col-12 col-md-6 col-lg-6 col-xl-4 mb-4">
                  <div class="card">
                    <div class="card-body">
                      <h6 class="mb-3">{{ $item->name }}</h6>
                      <div>
                        <img src="/images/date.svg" alt="" class="d-inline-block align-text-top mb-2">
                        {{ $item->date }}
                      </div>
                      <div>
                        <img src="/images/clock.svg" alt="" class="d-inline-block align-text-top mb-2">
                      {{ $item->time }}
                      </div>
                      <div>
                        <img src="/images/location.svg" alt="" class="d-inline-block align-text-top">
                      {{ $item->location }}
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