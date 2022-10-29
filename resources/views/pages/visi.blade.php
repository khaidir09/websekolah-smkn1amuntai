@extends('layouts.app')

@section('title')
    Visi Misi Sekolah
@endsection

@section('content')
    <div class="page-content">
        <section class="section-visi">
            <div class="container-fluid background-judul-halaman">
                <div class="text-center">
                    <div class="judul-halaman py-4">
                    <h3>Visi Misi & Tujuan Sasaran Sekolah</h3>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <img src="/images/visi.png" alt="" srcset=""/>
                    </div>
                </div>
                @foreach ($visions as $vision)
                    <h4 class="sub-judul">Visi</h4>
                    {{ $vision->visi }}
                    <h4 class="sub-judul">Misi</h4>
                    {!! $vision->misi !!}
                    <div class="row">
                        <div
                            class="col-12 text-center"
                            style="margin-top: 35px"
                        >
                            <img src="/images/tujuan.png" alt="" srcset=""/>
                        </div>
                    </div>
                    <h4 class="sub-judul">Tujuan</h4>
                    {!! $vision->tujuan !!}
                    <h4 class="sub-judul">Sasaran</h4>
                    {!! $vision->sasaran !!}
                @endforeach
            </div>
        </section>
    </div>
@endsection