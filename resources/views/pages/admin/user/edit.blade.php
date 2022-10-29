@extends('layouts.dashboard')

@section('title')
    Dashboard Pengguna
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Edit Pengguna</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li> {{ $error }} </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('user.update', $item->id) }}" method="post" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <div class="form-group">
                                <label for="title" class="mb-2"
                                    >Nama</label
                                >
                                <input type="text" name="name" class="form-control" value="{{ $item->name }}"/>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <div class="form-group">
                                <label for="title" class="mb-2"
                                    >Email</label
                                >
                                <input type="text" name="email" class="form-control" value="{{ $item->email }}"/>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <div class="form-group">
                                <label for="title" class="mb-2"
                                    >Password</label
                                >
                                <input type="text" name="password" class="form-control"/>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <div class="form-group">
                                <label for="status" class="mb-2">Status</label>
                                    <select name="status"
                                        class="form-select"
                                        aria-label="Default select example"
                                    >
                                        <option value="{{ $item->status }}" selected>{{ $item->status }}</option>
                                        <option value="Guru">Guru</option>
                                        <option value="TAS">TAS</option>
                                        <option value="Siswa">Siswa</option>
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