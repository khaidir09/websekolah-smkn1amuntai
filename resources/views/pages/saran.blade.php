@extends('layouts.app')

@section('title')
    Keluhan & Saran
@endsection

@section('content')
    <div class="page-content">
      <section class="section-saran">
        <div class="container-fluid background-judul-halaman">
          <div class="text-center">
            <div class="judul-halaman py-4">
              <h3>Keluhan & Saran</h3>
            </div>
          </div>
        </div>
        <div class="container">
          <div class="row">
              <div class="col-12 col-lg-6 align-self-center">
                <p>
                  Kami minta maaf Anda datang ke halaman ini. Pertama-tama terima kasih telah memberi kami kesempatan untuk melayani Anda dengan lebih baik.
                </p>
                <p>
                  Silahkan tinggalkan saran atau keluhan Anda kepada SMK Negeri 1 Amuntai. Pendapat Anda sangat penting bagi kami.
                </p>
                <p>
                  Mohon tambahkan nomor HP / WA Anda agar kami bisa menanggapinya.
                </p>
                <p>
                  Terima kasih banyak atas waktu Anda dan kami berharap dapat membuat Anda puas pada akhirnya.
                </p>
              </div>
              <div class="col-12 col-lg-6">
                <div class="card">
                  <div class="card-body">
                    <form action="{{ route('saran-store') }}" method="post" enctype="multipart/form-data">
                      @csrf
                      <div class="form-group mb-4">
                        <label for="title" class="mb-2">Nama</label>
                        <input type="text" name="name" class="form-control" required/>
                      </div>
                      <div class="form-group mb-4">
                        <label for="title" class="mb-2">Nomor HP / WA</label>
                        <input type="number" name="phone_number" class="form-control"/>
                          <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="phone_number" value="Tidak ada" id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                              Tidak bersedia menambahkan nomor
                            </label>
                          </div>
                      </div>
                      <div class="form-group">
                        <label for="name" class="mb-2">Keluhan / Saran</label>
                        <textarea class="form-control" name="saran" required></textarea>
                      </div>
                      <div class="mt-4">
                        <button type="submit" class="btn btn-primary w-100">
                          Kirim
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </section>
    </div>
@endsection