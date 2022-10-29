@extends('layouts.dashboard')

@section('title')
    Dashboard Agenda
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Edit Agenda</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li> {{ $error }} </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('agenda.update', $item->id) }}" method="post" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12 col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="name" class="mb-2">Nama Agenda</label>
                                    <input type="text" name="name" class="form-control" value="{{ $item->name }}"/>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="date" class="mb-2">Tanggal</label>
                                    <input type="text" name="date" class="form-control" value="{{ $item->date }}"/>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 mb-3">
                                <div class="form-group">
                                    <label for="time" class="mb-2">Waktu</label>
                                    <input type="text" name="time" class="form-control" value="{{ $item->time }}"/>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label for="location" class="mb-2">Tempat</label>
                                    <input type="text" name="location" class="form-control" value="{{ $item->location }}"/>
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