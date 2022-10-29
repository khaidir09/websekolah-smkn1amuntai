@extends('layouts.siswa')

@section('title')
    Dashboard Akun Saya
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row g-3 my-2">
      <h3 class="fs-4 mb-1">Akun Saya</h3>
      @if ($errors->any())
          <div class="alert alert-danger">
              <ul>
                  @foreach ($errors->all() as $error)
                      <li> {{ $error }} </li>
                  @endforeach
              </ul>
          </div>
      @endif
      <form action="{{ route('siswa-akun-saya-update', $user->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card">
          <div class="card-body">
            <div class="row mb-3">
              {{-- <div class="col-12 col-md-6 mb-3">
                <div class="form-group">
                  <label for="nisn" class="mb-2">NISN</label>
                  <input type="number" name="nisn" class="form-control @error('nisn') is-invalid @enderror" value="{{ $user->nisn }}"/>
                </div>
              </div> --}}
              <div class="col-12 col-lg-6 mb-3">
                <div class="form-group">
                  <label for="address" class="mb-2">Alamat Email</label>
                  <input type="text" name="email" class="form-control" value="{{ $user->email }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-6 mb-3">
                  <div class="form-group">
                  <label for="password" class="mb-2"
                      >Password</label
                  >
                  <input type="password" name="password" class="form-control"/>
                  <small>Kosongkan jika tidak ingin mengganti password</small>
                  </div>
              </div>
            </div>
            <div class="row mt-3">
              <div class="col text-end">
                <button type="submit" class="btn btn-primary">
                  Simpan
                </button>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
@endsection