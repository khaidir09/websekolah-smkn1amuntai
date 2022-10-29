@extends('layouts.app')

@section('title')
    Detail Program Keahlian
@endsection

@section('content')
    <div class="page-content">
      <section class="section-progli">
        <div class="container-fluid background-judul-halaman">
          <div class="text-center">
            <div class="judul-halaman py-4">
              <h3>{{ $competencies->name }}</h3>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="row">
            @foreach ($competencies->galleries as $gallery)
              <div class="col-12 col-md-4">
                <img src="{{ asset('storage/' . $gallery->photos) }}" class="w-100 mb-3" style="border-radius: 12px;"/>
              </div>
            @endforeach
          </div>
          <p>
            {!! $competencies->description !!}
          </p>
          <h5>
            Muatan Keahlian :
          </h5>
          <p>
            {!! $competencies->muatan !!}
          </p>
          <h5 class="mb-2">
            Prospek Pekerjaan :
          </h5>
          <p>
            {!! $competencies->prospek !!}
          </p>

          <div class="row">
            <h4 class="text-center judul-guru-produktif">Guru Produktif <br> {{ $competencies->name }} </h4>
            <div class="owl-carousel owl-carousel1 owl-theme">
              @foreach ($competencies->teachers as $teacher)
                  <div>
                    <div class="card text-center">
                      <div class="card-body">
                        @if ($teacher->avatar != null)
                            <img
                              src="{{ Storage::url($teacher->avatar) }}"
                              height="300"
                              class="w-75 mx-auto d-block img-user"
                              style="border-radius: 20px;"
                            />
                        @else
                            <img
                              src="{{ url('images/guru.png') }}"
                              height="300"
                              class="w-75 mx-auto d-block img-user"
                              style="border-radius: 20px;"
                            />
                        @endif
                        <h5 class="card-title title-blue mb-0 mt-2">{{ $teacher->name }}</h5>
                      </div>
                    </div>
                  </div>
              @endforeach
            </div>
          </div>

        </div>
      </section>
    </div>
@endsection

@push('addon-script')
<script src="{{ url('/vendor/OwlCarousel/dist/owl.carousel.min.js') }}"></script>
<script>
  (function () {
    "use strict";

    var carousels = function () {
      $(".owl-carousel1").owlCarousel({
        loop: true,
        center: true,
        margin: 30,
        responsiveClass: true,
        nav: false,
        responsive: {
          0: {
            items: 1,
            nav: false,
          },
          680: {
            items: 2,
            nav: false,
            loop: false,
          },
          1000: {
            items: 3,
            nav: true,
          },
        },
      });
    };

    (function ($) {
      carousels();
    })(jQuery);
  })();
</script>
@endpush

@push('addon-style')
    <link
    rel="stylesheet"
    href="{{ url('vendor/OwlCarousel/dist/assets/owl.carousel.min.css') }}"
/>
<link
    rel="stylesheet"
    href="{{ url('/vendor/OwlCarousel/dist/assets/owl.theme.default.min.css') }}"
/>
@endpush