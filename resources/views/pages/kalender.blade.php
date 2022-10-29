@extends('layouts.app')

@section('title')
    Jam Sekolah & Kalender Akademik
@endsection

@section('content')
    <div class="page-content">
        <section class="section-kalender">
            <div class="container-fluid background-judul-halaman">
                <div class="text-center">
                    <div class="judul-halaman py-4">
                    <h3>Jam Sekolah & Kalender Akademik</h3>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-sm-5">
                        <table class="table table-borderless">
                            <thead class="table-orange">
                                <tr>
                                    <th scope="col">Hari</th>
                                    <th scope="col">Waktu</th>
                                </tr>
                            </thead>
                            <tbody class="table-light">
                                <tr>
                                    <th scope="row">Senin</th>
                                    <td>07.30 - 17.15</td>
                                </tr>
                                <tr>
                                    <th scope="row">Selasa</th>
                                    <td>07.30 - 17.15</td>
                                </tr>
                                <tr>
                                    <th scope="row">Rabu</th>
                                    <td>07.30 - 16.30</td>
                                </tr>
                                <tr>
                                    <th scope="row">Kamis</th>
                                    <td>07.30 - 16.30</td>
                                </tr>
                                <tr>
                                    <th scope="row">Jum'at</th>
                                    <td>07.30 - 11.30</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <img src="/images/kalender2022.png" alt="" class="mt-4" />
                </div>
            </div>
        </section>
    </div>
@endsection