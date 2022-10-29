@extends('layouts.auth')

@section('title')
    Daftar Akun
@endsection

@section('content')
    <div class="page-content page-auth" id="register">
      <section class="section-register">
        <div class="container">
          <div
            class="row justify-content-center align-items-center row-login p-5 p-lg-0"
          >
            <div class="col-12 col-md-10 col-lg-10 col-xl-7 mb-5">
              <img src="/images/register.svg" alt="" class="d-block w-100" />
            </div>
            <div class="col-12 col-md-8 col-lg-6 col-xl-4">
              <div class="card">
                <div class="card-body px-4">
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
                  <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="form-group">
                      <label>Nama Lengkap</label>
                      <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" />
                      @error('name')
                          <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                      @enderror
                    </div>
                    <div class="form-group jarak-label">
                      <label>Nomor Induk Siswa Nasional</label>
                      <input type="number" name="nisn" class="form-control @error('nisn') is-invalid @enderror"/>
                      @error('nisn')
                          <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                      @enderror
                    </div>
                    <div class="form-group jarak-label">
                      <label for="email">Alamat Email</label>
                      <input
                        type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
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
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        id="password"
                      />
                      @error('password')
                          <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                      @enderror
                    </div>
                    <div class="form-group jarak-label">
                      <label for="password_confirmation">Konfirmasi Password</label>
                      <input
                        type="password"
                        name="password_confirmation"
                        class="form-control @error('password_confirmation') is-invalid @enderror"
                        id="password_confirmation"
                      />
                      @error('password_confirmation')
                          <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                      @enderror
                    </div>
                    {{-- <div class="form-group jarak-label">
                      <label for="exampleFormControlSelect1">Status</label>
                      <select
                        class="form-select"
                        name="status"
                        aria-label="Default select example"
                      >
                        <option selected>Pilih Status</option>
                        <option value="Siswa">Siswa</option>
                        <option value="Guru">Guru</option>
                        <option value="TAS">TAS</option>
                      </select>
                    </div> --}}
                    <div class="form-group jarak-label">
                      <label>Kelas</label>
                      <select name="class_rooms_id"
                          class="form-select"
                          aria-label="Default select example"
                      >
                          <option selected>Pilih Kelas</option>
                          @foreach ($classrooms as $classroom)-->
                            <option value="{{ $classroom->id }}">{{ $classroom->name }}</option>
                          @endforeach-->
                      </select>
                    </div>
                    <button type="submit" class="btn btn-primary d-block w-100">
                      Daftar
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
@endsection

