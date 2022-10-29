@extends('layouts.app')

@section('title')
    Program Keahlian SMK Negeri 1 Amuntai
@endsection

@section('content')
    <div class="page-content">
      <section class="section-program-keahlian">
        <div class="container-fluid background-judul-halaman">
          <div class="text-center">
            <div class="judul-halaman py-4">
              <h3>Program Keahlian</h3>
            </div>
          </div>
        </div>
        <div class="container">
          @foreach ($competencies as $item)
            <h4 class="sub-judul">
              {{ $item->name }}
            </h4>
            <div class="row">
              @foreach ($item->galleries as $gallery)
                <div class="col-12 col-md-4">
                  <img src="{{ asset('storage/' . $gallery->photos) }}" class="w-100 mb-3" style="border-radius: 12px;"/>
                </div>
              @endforeach
              <p>
                {!! $item->description !!}
              </p>
              <div class="col-12 text-center">
                <a href="{{ route('detail-program-keahlian', [$item->id, Str::slug($item->name)]) }}" class="btn btn-secondary"
                  ><h6>Baca Selengkapnya</h6>
                </a>
              </div>
            </div>
          @endforeach
        </div>
      </section>
    </div>
@endsection