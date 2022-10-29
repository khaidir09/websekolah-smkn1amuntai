@extends('layouts.app')

@section('title')
    Galeri Video
@endsection

@section('content')
    <div class="page-content">
      <section class="section-galeri-video">
        <div class="container-fluid background-judul-halaman">
          <div class="text-center">
            <div class="judul-halaman py-4">
              <h3>Galeri Video</h3>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="row justify-content-center">
            @foreach ($video_kegiatan as $item)
              <div class="col-12 col-lg-10 mb-4">
                <a href="{{ route('detail-galeri-video', [$item->id, Str::slug($item->name)]) }}">
                  <div class="card">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-12 col-md-9 align-self-center text-center text-md-start mb-2">
                            <h4>Kegiatan Sekolah</h4>
                        </div>
                        <div class="col-12 col-md-3 text-center text-md-end">
                          <span class="badge">
                            <div class="d-flex align-items-center">
                              <img
                                src="/images/icon-video.svg"
                                alt=""
                                class="me-2"
                              />
                              <div>
                                <h6>{{ $total_video_kegiatan }} Video</h6>
                              </div>
                            </div>
                          </span>
                        </div>                        
                      </div>
                    </div>
                  </div>
                </a>
              </div>
            @endforeach
            @foreach ($video_pembelajaran as $item)
              <div class="col-12 col-lg-10 mb-4">
                <a href="{{ route('detail-galeri-video', [$item->id, Str::slug($item->name)]) }}">
                  <div class="card">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-12 col-md-9 align-self-center text-center text-md-start mb-2">
                            <h4>Video Pembelajaran</h4>
                        </div>
                        <div class="col-12 col-md-3 text-center text-md-end">
                          <span class="badge">
                            <div class="d-flex align-items-center">
                              <img
                                src="/images/icon-video.svg"
                                alt=""
                                class="me-2"
                              />
                              <div>
                                <h6>{{ $total_video_pembelajaran }} Video</h6>
                              </div>
                            </div>
                          </span>
                        </div>                        
                      </div>
                    </div>
                  </div>
                </a>
              </div>
            @endforeach
            @foreach ($video_siswa as $item)
              <div class="col-12 col-lg-10 mb-4">
                <a href="{{ route('detail-galeri-video', [$item->id, Str::slug($item->name)]) }}">
                  <div class="card">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-12 col-md-9 align-self-center text-center text-md-start mb-2">
                            <h4>Karya Siswa</h4>
                        </div>
                        <div class="col-12 col-md-3 text-center text-md-end">
                          <span class="badge">
                            <div class="d-flex align-items-center">
                              <img
                                src="/images/icon-video.svg"
                                alt=""
                                class="me-2"
                              />
                              <div>
                                <h6>{{ $total_video_siswa }} Video</h6>
                              </div>
                            </div>
                          </span>
                        </div>                        
                      </div>
                    </div>
                  </div>
                </a>
              </div>
            @endforeach
            @foreach ($video_informasi as $item)
              <div class="col-12 col-lg-10">
                <a href="{{ route('detail-galeri-video', [$item->id, Str::slug($item->name)]) }}">
                  <div class="card">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-12 col-md-9 align-self-center text-center text-md-start mb-2">
                            <h4>Informasi Sekolah</h4>
                        </div>
                        <div class="col-12 col-md-3 text-center text-md-end">
                          <span class="badge">
                            <div class="d-flex align-items-center">
                              <img
                                src="/images/icon-video.svg"
                                alt=""
                                class="me-2"
                              />
                              <div>
                                <h6>{{ $total_video_informasi }} Video</h6>
                              </div>
                            </div>
                          </span>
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