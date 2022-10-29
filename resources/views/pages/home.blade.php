@extends('layouts.app')

@section('title')
    SMK Negeri 1 Amuntai
@endsection

@section('content')
    <div class="page-content">
      <section class="section-carousel">
        <div class="container">
          <div
            id="carouselExampleControls"
            class="carousel slide"
            data-bs-ride="carousel"
          >
            <div class="carousel-inner">
              @php $i = 1; @endphp
              @foreach ($banners as $banner)
                <div class="carousel-item {{ $i == '1' ? 'active' : '' }}">
                @php $i++; @endphp
                  <a href="{{ $banner->url }}" target="__blank">
                    <img
                    src="{{ asset('storage/' . $banner->photo) }}"
                      class="d-block w-100 carousel-img"
                      alt="..."
                    />
                  </a>
                </div>
              @endforeach
            </div>
            <button
              class="carousel-control-prev"
              type="button"
              data-bs-target="#carouselExampleControls"
              data-bs-slide="prev"
            >
              <span
                class="carousel-control-prev-icon"
                aria-hidden="true"
              ></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button
              class="carousel-control-next"
              type="button"
              data-bs-target="#carouselExampleControls"
              data-bs-slide="next"
            >
              <span
                class="carousel-control-next-icon"
                aria-hidden="true"
              ></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </section>
      
      <section class="section-informasi-terbaru">
        <div class="container">
          <h3 class="text-center judul">Informasi Terbaru</h3>
          <div class="row">
            <div class="col-12 col-lg-6 align-self-center">
              <?php $count = 1; ?>
              @foreach ($informations as $information)
                  <a href="{{ route('detail-informasi', [$information->id, Str::slug($information->title)]) }}" style="text-decoration: none">
                    <div class="row mb-3">
                      <div class="col-2 col-sm-1 col-lg-2 text-center">
                        <span
                          class="badge bg-custom rounded-circle"
                          style="font-size: 16px"
                        >
                          {{ $count }}
                        </span>
                      </div>
                      <div class="col-10 col-sm-11 col-lg-10 align-self-center">
                        <h6>{{ $information->title }}</h6>
                      </div>
                    </div>
                  </a>
              <?php $count++; ?> 
              @endforeach
            </div>
            <div class="col-12 col-lg-6 text-center d-none d-lg-block">
              <img src="images/informasi.png" alt="" srcset="" />
            </div>
            <div class="col-12 text-center button-cta">
              <a href="{{ route('informasi') }}" class="btn btn-secondary"
                ><h6>Lihat Informasi Selengkapnya</h6>
              </a>
            </div>
          </div>
        </div>
      </section>
      <section class="section-berita-terbaru">
        <div class="container">
          <h3 class="text-center judul">Berita Terbaru</h3>
          <div class="row">
            <div class="col-12 col-lg-6 text-center d-none d-lg-block">
              <img src="images/berita.png" alt="" srcset="" />
            </div>
            <div class="col-12 col-lg-6 align-self-center">
              @foreach ($news as $item)
                <a href="{{ route('detail-berita', [$item->id, Str::slug($item->title)]) }}" style="text-decoration: none">
                  <div class="card mb-3">
                    <div class="row g-0">
                      <div class="col-md-4 text-md-center mb-2">
                        <img
                          src="{{ asset('storage/' . $item->photo) }}"
                          class="img-fluid"
                          alt="..."
                          style="border-radius: 12px;"
                        />
                      </div>
                      <div class="col-md-8">
                        <div class="card-body">
                          <h6 class="card-title">
                            {{ $item->title }}
                          </h6>
                          <p class="card-text text-brown">
                            {{ showDateTime($item->created_at, 'd F Y') }}
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                </a>
              @endforeach
            </div>

            <div class="col-12 text-center button-cta">
              <a href="{{ route('berita') }}" class="btn btn-secondary"
                ><h6>Lihat Berita Selengkapnya</h6>
              </a>
            </div>
          </div>
        </div>
      </section>
      <section class="section-prestasi-terbaru">
        <div class="container">
          <h3 class="text-center judul">Prestasi Terbaru</h3>
          <div class="row">
            <div class="col-12 col-lg-6 align-self-center">
              <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                  @php $i = 1; @endphp
                  @foreach ($achievements as $prestasi)
                    <div class="carousel-item {{ $i == '1' ? 'active' : '' }}">
                      @php $i++; @endphp
                      <img
                        src="{{ asset('storage/' . $prestasi->photo) }}"
                        class="d-block w-100 carousel-img"
                        alt="..."
                      />
                      <div class="carousel-caption d-none d-md-block">
                        <div class="card">
                          <div class="card-body">
                            <h6>{{ $prestasi->name }}</h6>
                            <p>Tingkat {{ $prestasi->tingkat }}, Tahun {{ $prestasi->year }}</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
                
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>

            </div>
            <div class="col-12 col-lg-6 text-center d-none d-lg-block">
              <img src="images/prestasi.svg" alt="" srcset="" />
            </div>
            <div class="col-12 text-center button-cta">
              <a href="{{ route('prestasi') }}" class="btn btn-secondary"
                ><h6>Lihat Prestasi Selengkapnya</h6>
              </a>
            </div>
          </div>
        </div>
      </section>
      
      <section class="section-ekstrakurikuler">
        <div class="container">
          <div class="row">
            <h3 class="judul text-center">Kegiatan Ekstrakurikuler</h3>
            <div class="owl-carousel owl-carousel1 owl-theme">
              @foreach ($extracurriculars as $item)
                <div>
                  <div class="card text-center">
                    <img
                      src="{{ asset('storage/' . $item->photo) }}"
                      class="card-img-top"
                      style="height: 210px"
                    />
                    <div class="card-body">
                      <h5 class="card-title title-blue">{{ $item->name }}</h5>
                      <div class="card-text">
                        <h6>Pembina</h6>
                        <p>{{ $item->mentor }}</p>
                      </div>
                      <a href="http://wa.me/{{ $item->phone }}" class="btn btn-secondary">
                        <h6>Daftar</h6>
                      </a>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </section>
      
      <section class="section-video-profil">
        <div class="container">
          <div class="row">
            <div class="col-12 col-lg-6 align-self-center">
              <h3 class="judul-video-profil text-center text-lg-start">Video Profil Sekolah</h3>
              <p>
                Video profil sekolah memperkenalkan kepada kalian hal-hal berkaitan dengan lingkungan sekolah, fasilitas umum sekolah, fasilitas pembelajaran, ruang belajar, kegiatan siswa dan masih banyak lagi.
              </p>
              <p>
                Biar kalian tidak penasaran apa saja yang ada di dalam SMK Negeri 1 Amuntai, segera tonton video profilnya.
              </p>
              <div class="button-cta d-none d-lg-block">
                <a href="{{ route('galeri-video') }}" class="btn btn-secondary"
                  ><h6>Galeri Video Selengkapnya</h6>
                </a>
              </div>
            </div>
            <div class="col-12 col-lg-6">
              <iframe height="345" src="https://www.youtube.com/embed/W4TqLSwGhtQ" class="w-100 frame-video-profil" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <div class="col-12 text-center button-cta d-sm-block d-lg-none">
              <a href="{{ route('galeri-video') }}" class="btn btn-secondary"
                ><h6>Galeri Video Selengkapnya</h6>
              </a>
            </div>
          </div>
        </div>
      </section>
      <section class="section-kompetensi">
        <div class="container">
          <div class="row">
            <div class="col-12 judul text-center">
              <h3>Program Keahlian</h3>
            </div>
            <div class="col-12">
                <ul
                  class="nav nav-pills mb-3 justify-content-center"
                  id="pills-tab"
                  role="tablist"
                >
                  @foreach ($competencies as $competency)
                    <li class="nav-item" role="presentation">
                      <button
                        class="nav-link {{ $competency->id == 1 ? 'active' : '' }}"
                        id="pills-home-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#pills-home{{ $competency->id }}"
                        type="button"
                        role="tab"
                        aria-controls="pills-home"
                        aria-selected="true"
                      >
                      <h5>{{ $competency->name }}</h5>
                      </button>
                    </li>
                  @endforeach
                </ul>
                <div class="tab-content" id="pills-tabContent">
                  @foreach ($competencies as $competency)
                    <div
                      class="tab-pane fade {{ $competency->id == 1 ? 'show active' : '' }}"
                      id="pills-home{{ $competency->id }}"
                      role="tabpanel"
                      aria-labelledby="pills-home-tab"
                    >
                      <div class="row">
                          <div class="col-12 col-lg-4 text-center mb-md-3">
                            <img src="{{ asset('storage/' . $competency->galleries->first()->photos ?? '') }}" class="w-100" style="border-radius: 12px;"/>
                          </div>
                          <div class="col-12 col-md-6 col-lg-4 mt-3 mt-md-0">
                            <h5 class="subtitle">Muatan Peminatan Kejuran :</h5>
                            <p>
                              {!! $competency->muatan !!}
                            </p>
                          </div>
                          <div class="col-12 col-md-6 col-lg-4">
                            <h5 class="subtitle">Prospek Pekerjaan :</h5>
                            <p class="mt-3">
                              {!! $competency->prospek !!}
                            </p>
                          </div>
                        </div>
                    </div>
                  @endforeach
                </div>
                <div class="col-12 text-center button-cta">
                  <a href="{{ route('program-keahlian') }}" class="btn btn-secondary"
                    ><h6>Lihat Program Keahlian Selengkapnya</h6>
                  </a>
                </div>
              </div>
          </div>
        </div>
      </section>
      
      <section class="section-statistik-siswa">
        <h3 class="text-center judul">Jumlah Peserta Didik Aktif</h3>
        <div class="container-fluid">
          <div class="row justify-content-center">
            <div class="col-10 col-md-5 col-lg-4 col-xl-3 mb-3">
              <div class="card">
                <div class="card-body">
                  <h3 class="card-title text-center">Kelas X</h3>
                  <h1 class="card-text text-center title-blue mb-4">{{ $total_students->x_mm + $total_students->x_tkj + $total_students->x_bdp + $total_students->x_otkp + $total_students->x_akl + $total_students->x_fkk }}</h1>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>DKV</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->x_mm }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>TJKT</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->x_tkj }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>Bisnis Digital</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->x_bdp }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>MPLB</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->x_otkp }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>AKT</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->x_akl }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>Tek. Farmasi</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->x_fkk }}</h6>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-10 col-md-5 col-lg-4 col-xl-3 mb-3">
              <div class="card">
                <div class="card-body">
                  <h3 class="card-title text-center">Kelas XI</h3>
                  <h1 class="card-text text-center title-blue mb-4">{{ $total_students->xi_mm + $total_students->xi_tkj + $total_students->xi_bdp + $total_students->xi_otkp + $total_students->xi_akl + $total_students->xi_fkk }}</h1>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>Multimedia</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->xi_mm }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>TKJ</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->xi_tkj }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>BDP</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->xi_bdp }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>OTKP</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->xi_otkp }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>AKL</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->xi_akl }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>FKK</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->xi_fkk }}</h6>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-10 col-md-5 col-lg-4 col-xl-3 mb-3">
              <div class="card">
                <div class="card-body">
                  <h3 class="card-title text-center">Kelas XII</h3>
                  <h1 class="card-text text-center title-blue mb-4">{{ $total_students->xii_mm + $total_students->xii_tkj + $total_students->xii_bdp + $total_students->xii_otkp + $total_students->xii_akl + $total_students->xii_fkk }}</h1>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>Multimedia</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->xii_mm }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>TKJ</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->xii_tkj }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>BDP</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->xii_bdp }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>OKTP</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->xii_otkp }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>AKL</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->xii_akl }}</h6>
                      </span>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <div class="col-6">
                      <h6>FKK</h6>
                    </div>
                    <div class="col-6 text-end">
                      <span class="badge">
                        <h6 class="text-orange">{{ $total_students->xii_fkk }}</h6>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="section-statistik-pegawai">
        <h3 class="text-center judul">Jumlah Guru & TAS</h3>
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-12 col-md-6 col-lg-4 mb-3">
              <div class="card card-danger">
                <div class="card-header text-center">
                  <h3 class="card-title mb-0">Guru</h3>
                </div>
                <div class="card-body text-center">
                    <canvas id="chartGuru" width="200" height="100"></canvas>
                    <span class="badge rounded-pill bg-primary text-white">
                        <h5>{{ $total_guru }} Orang</h5>
                    </span>
                </div>
              </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
              <div class="card card-danger">
                <div class="card-header text-center">
                  <h3 class="card-title mb-0">TAS</h3>
                </div>
                <div class="card-body text-center">
                    <canvas id="chartTas" width="200" height="100"></canvas>
                    <span class="badge rounded-pill bg-primary text-white">
                        <h5>{{ $total_tas }} Orang</h5>
                    </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!--<section class="section-partnership">-->
      <!--  <div class="container">-->
      <!--    <h3 class="text-center judul">Partnership</h3>-->
      <!--    <div class="row text-center">-->
      <!--      <div class="col-12 col-md-4 mb-3">-->
      <!--        <img src="/images/partner1.png" alt="" srcset="" />-->
      <!--      </div>-->
      <!--      <div class="col-12 col-md-4 mb-3">-->
      <!--        <img src="/images/partner2.png" alt="" srcset="" />-->
      <!--      </div>-->
      <!--      <div class="col-12 col-md-4">-->
      <!--        <img src="/images/partner3.png" alt="" srcset="" />-->
      <!--      </div>-->
      <!--    </div>-->
      <!--  </div>-->
      <!--</section>-->
      <section class="section-saran-cta">
        <div class="container-fluid" style="padding-top: 0;">
          <div class="row justify-content-center">
            <div class="col-12 col-lg-6 col-xl-5 text-center mb-5">
              <img src="{{ url('images/img-saran.svg') }}" alt="">
            </div>
            <div class="col-12 col-lg-6 col-xl-5 text-center align-self-center">
              <h3>Punya Keluhan atau Saran ?</h3>
              <a href="{{ route('saran') }}" class="btn btn-primary mt-4">
                Jangan Sungkan, Silahkan Ajukan Disini
              </a>
            </div>
          </div>
        </div>
      {{-- <a href='https://www.freepik.com/vectors/complaint'>Complaint vector created by freepik - www.freepik.com</a>
      <a href='https://www.freepik.com/vectors/complaint'>Complaint vector created by freepik - www.freepik.com</a> --}}
      </section>
    </div>
@endsection

@push('addon-script')
<script src="/vendor/OwlCarousel/dist/owl.carousel.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
<script>
  const ctx = document.getElementById('chartGuru').getContext('2d');
  const chartGuru = new Chart(ctx, {
      type: 'doughnut',
      data: {
          labels: ['PNS', 'PPPK', 'Kontrak Provinsi', 'Honor Sekolah'],
          datasets: [{
              label: '# of Votes',
              data: [{{ $guru_pns }}, {{ $guru_pppk }}, {{ $guru_provinsi }}, {{ $guru_sekolah }}],
              backgroundColor: [
                  'rgba(255, 99, 132, 0.2)',
                  'rgba(54, 162, 235, 0.2)',
                  'rgba(255, 206, 86, 0.2)',
                  'rgba(75, 192, 192, 0.2)'
              ],
              borderColor: [
                  'rgba(255, 99, 132, 1)',
                  'rgba(54, 162, 235, 1)',
                  'rgba(255, 206, 86, 1)',
                  'rgba(75, 192, 192, 1)'
              ],
              borderWidth: 1
          }]
      },
        options: {
          layout: {
              padding: 20
          }
      },
  });

  const ctx1 = document.getElementById('chartTas').getContext('2d');
  const chartTas = new Chart(ctx1, {
      type: 'doughnut',
      data: {
          labels: ['PNS', 'PPPK', 'Kontrak Provinsi', 'Honor Sekolah'],
          datasets: [{
              label: '# of Votes',
              data: [{{ $tas_pns }}, 0, {{ $tas_provinsi }}, {{ $tas_sekolah }}],
              backgroundColor: [
                  'rgba(255, 99, 132, 0.2)',
                  'rgba(54, 162, 235, 0.2)',
                  'rgba(255, 206, 86, 0.2)',
                  'rgba(75, 192, 192, 0.2)'
              ],
              borderColor: [
                  'rgba(255, 99, 132, 1)',
                  'rgba(54, 162, 235, 1)',
                  'rgba(255, 206, 86, 1)',
                  'rgba(75, 192, 192, 1)'
              ],
              borderWidth: 1
          }]
      },
        options: {
          layout: {
              padding: 20
          }
      },
  });
</script>
@endpush

@push('addon-style')
<link
    rel="stylesheet"
    href="vendor/OwlCarousel/dist/assets/owl.carousel.min.css"
/>
<link
    rel="stylesheet"
    href="/vendor/OwlCarousel/dist/assets/owl.theme.default.min.css"
/>
<style>
  .section-footer {
    margin-top: 0;
  }
</style>
@endpush