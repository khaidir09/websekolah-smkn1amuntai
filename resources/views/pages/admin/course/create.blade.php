@extends('layouts.dashboard')

@section('title')
    Dashboard Mata Pelajaran
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Tambah Mata Pelajaran Baru</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li> {{ $error }} </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('mata-pelajaran.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12">
                                <div class="form-group">
                                <label for="title" class="mb-2"
                                    >Nama Mata Pelajaran</label
                                >
                                <input type="text" name="name" class="form-control" required/>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="category" class="mb-2">Kategori Pelajaran</label>
                                    <select name="category"
                                        class="form-select"
                                        aria-label="Default select example"
                                    >
                                        <option selected>Pilih Kategori</option>
                                        <option value="Muatan Nasional">Muatan Nasional</option>
                                        <option value="Muatan Kewilayahan">Muatan Kewilayahan</option>
                                        <option value="Muatan Peminatan Kejuruan">Muatan Peminatan Kejuruan</option>
                                    </select>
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