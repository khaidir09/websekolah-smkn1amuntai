@extends('layouts.dashboard')

@section('title')
    Dashboard Statistik Siswa
@endsection

@section('content')
  <div class="container-fluid px-4">
    <div class="row g-3 my-2">
      <h3 class="fs-4 mb-1">Statistik Siswa</h3>
      @if ($errors->any())
          <div class="alert alert-danger">
              <ul>
                  @foreach ($errors->all() as $error)
                      <li> {{ $error }} </li>
                  @endforeach
              </ul>
          </div>
      @endif
      <form action="{{ route('dashboard-statistik-update', $total_students->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card">
          <div class="card-body">
            <div class="row mb-3">
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 10 Multimedia</label>
                  <input type="number" name="x_mm" class="form-control" value="{{ $total_students->x_mm }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 10 TKJ</label>
                  <input type="number" name="x_tkj" class="form-control" value="{{ $total_students->x_tkj }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 10 BDP</label>
                  <input type="number" name="x_bdp" class="form-control" value="{{ $total_students->x_bdp }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 10 AKL</label>
                  <input type="number" name="x_akl" class="form-control" value="{{ $total_students->x_akl }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 10 OTKP</label>
                  <input type="number" name="x_otkp" class="form-control" value="{{ $total_students->x_otkp }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 10 Farmasi</label>
                  <input type="number" name="x_fkk" class="form-control" value="{{ $total_students->x_fkk }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 11 Multimedia</label>
                  <input type="number" name="xi_mm" class="form-control" value="{{ $total_students->xi_mm }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 11 TKJ</label>
                  <input type="number" name="xi_tkj" class="form-control" value="{{ $total_students->xi_tkj }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 11 BDP</label>
                  <input type="number" name="xi_bdp" class="form-control" value="{{ $total_students->xi_bdp }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 11 AKL</label>
                  <input type="number" name="xi_akl" class="form-control" value="{{ $total_students->xi_akl }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 11 OTKP</label>
                  <input type="number" name="xi_otkp" class="form-control" value="{{ $total_students->xi_otkp }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 11 Farmasi</label>
                  <input type="number" name="xi_fkk" class="form-control" value="{{ $total_students->xi_fkk }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 12 Multimedia</label>
                  <input type="number" name="xii_mm" class="form-control" value="{{ $total_students->xii_mm }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 12 TKJ</label>
                  <input type="number" name="xii_tkj" class="form-control" value="{{ $total_students->xii_tkj }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 12 BDP</label>
                  <input type="number" name="xii_bdp" class="form-control" value="{{ $total_students->xii_bdp }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 12 AKL</label>
                  <input type="number" name="xii_akl" class="form-control" value="{{ $total_students->xii_akl }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 12 OTKP</label>
                  <input type="number" name="xii_otkp" class="form-control" value="{{ $total_students->xii_otkp }}"/>
                </div>
              </div>
              <div class="col-12 col-lg-4">
                <div class="form-group">
                  <label for="name" class="mb-2">Kelas 12 Farmasi</label>
                  <input type="number" name="xii_fkk" class="form-control" value="{{ $total_students->xii_fkk }}"/>
                </div>
              </div>
            </div>
            <div class="row">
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