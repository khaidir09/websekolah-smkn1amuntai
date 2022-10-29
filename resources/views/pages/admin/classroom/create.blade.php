@extends('layouts.dashboard')

@section('title')
    Dashboard Ruang Kelas
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Tambah Ruang Kelas Baru</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li> {{ $error }} </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('classroom.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12 col-md-6 mb-2">
                                <div class="form-group">
                                <label class="mb-2">Nama Kelas</label>
                                <input type="text" name="name" class="form-control"/>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-2">
                                <div class="form-group">
                                    <label class="mb-2">Program Keahlian</label>
                                    <select name="competencies_id" class="form-select">
                                        @foreach ($competencies as $competency)
                                            <option value="{{ $competency->id }}">{{ $competency->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label class="mb-2">Wali Kelas</label>
                                    <select name="users_id" class="form-select">
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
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