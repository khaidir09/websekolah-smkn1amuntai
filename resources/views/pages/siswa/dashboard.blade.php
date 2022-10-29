@extends('layouts.siswa')

@section('title')
    Dashboard Siswa
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        Program Keahlian
                    </div>
                    <h5 class="card-siswa-content">{{ Auth::user()->classroom->competency->name }}</h5>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        Kelas
                    </div>
                    <h5 class="card-siswa-content">{{ Auth::user()->classroom->name }}</h5>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        Wali Kelas
                    </div>
                    <h5 class="card-siswa-content">{{ Auth::user()->classroom->user->name }}</h5>
                </div>
            </div>
        </div>
        {{-- <div class="row g-3 my-2">
            <div>
                <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                    <th scope="col">No.</th>
                    <th scope="col">Hari | Jam Ke | Waktu</th>
                    <th scope="col">Mata Pelajaran</th>
                    <th scope="col">Guru</th>
                    </tr>
                </thead>
                <tbody class="table-light">
                    <tr>
                    <th scope="row">1</th>
                    <td>Senin | 1 | 07.30 - 08.15</td>
                    <td>Upacara Bendera</td>
                    <td>Pembina Upacara</td>
                    </tr>
                    <tr>
                    <th scope="row">2</th>
                    <td>Senin | 2 | 08.15 - 09.00</td>
                    <td>Pendidikan Agama & Budi Pekerti</td>
                    <td>AJAT SUDRAJAT, S. Ag</td>
                    </tr>
                    <tr>
                    <th scope="row">3</th>
                    <td>Senin | 3 | 09.00 - 09.45</td>
                    <td>Pendidikan Agama & Budi Pekerti</td>
                    <td>AJAT SUDRAJAT, S. Ag</td>
                    </tr>
                    <tr>
                    <th scope="row">4</th>
                    <td>Senin | 4 | 10.00 - 10.45</td>
                    <td>Pendidikan Agama & Budi Pekerti</td>
                    <td>AJAT SUDRAJAT, S. Ag</td>
                    </tr>
                    <tr>
                    <th scope="row">5</th>
                    <td>Senin | 5 | 10.45 - 11.30</td>
                    <td>Teknologi Layanan Jaringan</td>
                    <td>HAMIDHAN</td>
                    </tr>
                    <tr>
                    <th scope="row">6</th>
                    <td>Senin | 6 | 11.30 - 12.15</td>
                    <td>Teknologi Layanan Jaringan</td>
                    <td>HAMIDHAN</td>
                    </tr>
                    <tr>
                    <th scope="row">7</th>
                    <td>Senin | 7 | 12.30 - 13.15</td>
                    <td>Administrasi Infrastruktur Jaringan</td>
                    <td>AKHMAD FAKHRUDDIN NOOR, S. Kom</td>
                    </tr>
                    <tr>
                    <th scope="row">8</th>
                    <td>Senin | 8 | 13.15 - 14.00</td>
                    <td>Administrasi Infrastruktur Jaringan</td>
                    <td>AKHMAD FAKHRUDDIN NOOR, S. Kom</td>
                    </tr>
                    <tr>
                    <th scope="row">9</th>
                    <td>Senin | 9 | 14.00 - 14.45</td>
                    <td>Pendidikan Pancasila & Kewarganegaraan</td>
                    <td>SAHABUDIN NOOR, S. Pd</td>
                    </tr>
                    <tr>
                    <th scope="row">10</th>
                    <td>Senin | 10 | 15.00 - 15.45</td>
                    <td>Pendidikan Pancasila & Kewarganegaraan</td>
                    <td>SAHABUDIN NOOR, S. Pd</td>
                    </tr>
                    <tr>
                    <th scope="row">11</th>
                    <td>Senin | 11 | 15.45 - 16.30</td>
                    <td>Bahasa Inggris dan Bahasa Asing Lainnya</td>
                    <td>RAKHMAD FELANIE, M. Pd</td>
                    </tr>
                    <tr>
                    <th scope="row">12</th>
                    <td>Senin | 12 | 16.30 - 17.15</td>
                    <td>Bahasa Inggris dan Bahasa Asing Lainnya</td>
                    <td>RAKHMAD FELANIE, M. Pd</td>
                    </tr>
                </tbody>
            </table>
            </div>
        </div> --}}
    </div>
@endsection