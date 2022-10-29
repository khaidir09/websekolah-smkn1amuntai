@extends('layouts.app')

@section('title')
    Sejarah Sekolah
@endsection

@section('content')
    <div class="page-content">
      <section class="section-sejarah">
        <div class="container-fluid background-judul-halaman">
          <div class="text-center">
            <div class="judul-halaman py-4">
              <h3>Sejarah Sekolah</h3>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
              <div class="accordion" id="accordionFlushExample">
                <?php $count = 0; ?>
                @foreach ($histories as $history)
                  <div class="accordion-item">
                    <h2 class="accordion-header" id="flush-headingOne">
                      <button
                        class="accordion-button collapsed"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#flush-collapseOne{{ $count }}"
                        aria-expanded="false"
                        aria-controls="flush-collapseOne{{ $count }}"
                      >
                      <h4>{{ $history->year }}</h4>
                      </button>
                    </h2>
                    <div
                      id="flush-collapseOne{{ $count }}"
                      class="accordion-collapse collapse"
                      aria-labelledby="flush-headingOne"
                      data-bs-parent="#accordionFlushExample"
                    >
                      <div class="accordion-body">
                        {!! $history->description !!}
                      </div>
                    </div>
                  </div>
                <?php $count++; ?> 
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
@endsection