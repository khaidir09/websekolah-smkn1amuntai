@extends('layouts.auth')

@section('title')
    Masuk Akun
@endsection

@section('content')
    <div class="page-content page-auth">
      <section class="section-login">
        <div class="container">
          <div
            class="row justify-content-center align-items-center row-login p-5 p-lg-0"
          >
            <div class="col-12 col-md-10 col-lg-6 col-xl-6 mb-5">
              <img src="/images/img-login.png" alt="" class="d-block w-100" />
            </div>
            <div class="col-12 col-md-8 col-lg-6 col-xl-4">
              <div class="card">
                <div class="card-body">
                  <div class="row justify-content-center">
                    <div class="col-5 col-md-2 col-lg-2 col-logo text-center">
                      <img src="/images/logo-footer.png" alt="" srcset="" />
                    </div>
                    <div
                      class="col-8 col-md-7 col-lg-6 align-self-center col-nama d-none d-md-block"
                    >
                      <h6>SMK Negeri 1 Amuntai</h6>
                    </div>
                  </div>
                  <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                      <label for="email">Alamat Email</label>
                      <input
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required autocomplete="email" autofocus
                      />
                      @error('email')
                          <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                      @enderror
                    </div>
                    <div class="form-group jarak-label">
                      <label for="password">Password</label>
                      <input
                        type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        name="password" required autocomplete="current-password"
                        id="password"
                      />
                      @error('password')
                          <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                      @enderror
                    </div>

                    <button type="submit" class="btn btn-primary d-block w-100">
                      Masuk
                    </button>
                    <p class="text-center">Belum punya akun?</p>
                    <a
                      href="{{ route('register') }}"
                      class="btn btn-secondary d-block w-100"
                    >
                      Daftar
                    </a>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
@endsection