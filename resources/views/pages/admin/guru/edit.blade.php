@extends('layouts.dashboard')

@section('title')
    Dashboard Guru
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Edit Guru</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li> {{ $error }} </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('guru.update', $item->id) }}" method="post" enctype="multipart/form-data">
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
                                    >NIP</label
                                >
                                <input type="text" name="nip" class="form-control" value="{{ $item->nip }}"/>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <div class="form-group">
                                <label for="title" class="mb-2"
                                    >Alamat</label
                                >
                                <input type="text" name="address" class="form-control" value="{{ $item->address }}"/>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <div class="form-group">
                                <label for="title" class="mb-2"
                                    >Nomor HP</label
                                >
                                <input type="number" name="phone_number" class="form-control" value="{{ $item->phone_number }}"/>
                                </div>
                            </div>
                            <!--<div class="col-12 col-md-6 mb-3">-->
                            <!--    <div class="form-group">-->
                            <!--    <label for="competencies_id" class="mb-2">Guru Produktif</label>-->
                            <!--        <select name="competencies_id"-->
                            <!--            class="form-select"-->
                            <!--            aria-label="Default select example"-->
                            <!--        >-->
                            <!--            <option value="{{ $item->competencies_id }}" selected>{{ $item->competencies_name }}</option>-->
                            <!--            @foreach ($competencies as $competency)-->
                            <!--                <option value="{{ $competency->id }}">{{ $competency->name }}</option>-->
                            <!--            @endforeach-->
                            <!--        </select>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <div class="col-12 col-md-6 mb-3">
                                <div class="form-group">
                                <label for="status" class="mb-2">Status Pegawai</label>
                                    <select name="status_pegawai"
                                        class="form-select"
                                        aria-label="Default select example"
                                    >
                                        <option value="{{ $item->status_pegawai }}" selected>{{ $item->status_pegawai }}</option>
                                        <option value="PNS">PNS</option>
                                        <option value="PPPK">PPPK</option>
                                        <option value="Kontrak Provinsi">Kontrak Provinsi</option>
                                        <option value="Honor Sekolah">Honor Sekolah</option>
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