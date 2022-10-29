@extends('layouts.auth')

@section('title')
    Daftar Akun
@endsection

@section('content')
    <div class="page-content page-auth">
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
                  <form>
                    <div class="form-group">
                      <label>Nama Lengkap</label>
                      <input type="text" class="form-control" />
                    </div>
                    <div class="form-group jarak-label">
                      <label for="exampleInputEmail1">Alamat Email</label>
                      <input
                        type="email"
                        class="form-control"
                        id="exampleInputEmail1"
                      />
                    </div>
                    <div class="form-group jarak-label">
                      <label for="exampleInputPassword1">Password</label>
                      <input
                        type="password"
                        class="form-control"
                        id="exampleInputPassword1"
                      />
                    </div>
                    <div class="form-group jarak-label">
                      <label for="exampleFormControlSelect1">Status</label>
                      <select
                        class="form-select"
                        aria-label="Default select example"
                      >
                        <option selected>Pilih Status</option>
                        <option value="1">Siswa</option>
                        <option value="2">Guru</option>
                        <option value="3">TAS</option>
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