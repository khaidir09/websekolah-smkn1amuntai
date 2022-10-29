@extends('layouts.app')

@section('title')
    Sarana & Prasarana Sekolah
@endsection

@section('content')
    <div class="page-content">
        <section class="section-sarana">
            <div class="container-fluid background-judul-halaman">
                <div class="text-center">
                    <div class="judul-halaman py-4">
                    <h3>Sarana & Prasarana Sekolah</h3>
                    </div>
                </div>
            </div>
            <div class="container">
                @foreach ($facilities as $facility)
                    <h4 class="sub-judul" style="margin-bottom: 0;">{{ $facility->name }}</h4>
                    <p>
                        {!! $facility->description !!}
                    </p>
                    <div class="row">
                        @foreach ($facility->galleries as $gallery)
                            <div class="col-md-4 py-1">
                                <img src="{{ asset('storage/' . $gallery->photos) }}" class="w-100" style="border-radius: 12px;">
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection