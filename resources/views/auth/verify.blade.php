@extends('layouts.auth')

@section('title')
    Verifikasi Email
@endsection

@section('content')
    <div class="page-content page-verify">
      <section class="section-verify text-center">
        <div class="container">
          <div class="img-verify">
            <img src="/images/img-login.png" alt="" />
          </div>
          <div class="text-content">
            <h4>Selamat, akun anda sudah berhasil dibuat!</h4>
            <p class="verifikasi">
              Untuk keamanan akun, silahkan verifikasi dulu akun anda melalui
              email yang telah kami kirimkan.
            </p>
            <p class="belum title-blue">Belum menerima email verifikasi ?</p>
            <button type="submit" class="btn btn-primary">Kirim Ulang</button>
          </div>
        </div>
      </section>
    </div>
@endsection