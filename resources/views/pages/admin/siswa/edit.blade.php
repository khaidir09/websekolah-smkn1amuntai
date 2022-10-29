@extends('layouts.dashboard')

@section('title')
    Dashboard Siswa
@endsection

@section('content')
    <div class="container-fluid px-4">
        <div class="row g-3 my-2">
            <h3 class="fs-4 mb-1">Edit Siswa</h3>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li> {{ $error }} </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('siswa.update', $item->id) }}" id="locations" method="post" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="row">
                    <div class="col-lg-6 mb-3">
                    <div class="d-flex flex-column">
                        <div class="mb-3">
                        <div class="card">
                            <div class="card-header">
                                Biodata Peserta Didik
                            </div>
                            <div class="card-form">
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Nama Lengkap Peserta Didik</label>
                                <input type="text" name="name" class="form-control" value="{{ $item->name }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Nomor Induk Siswa Nasional (NISN)</label>
                                <input type="number" name="nisn" class="form-control" value="{{ $item->nisn }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Nomor Induk Kependudukan (NIK)</label>
                                <input type="number" name="nik" class="form-control" value="{{ $item->nik }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Email</label>
                                <input type="text" name="email" class="form-control" value="{{ $item->email }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Jenis Kelamin</label>
                                <select name="genders"
                                    class="form-select"
                                    aria-label="Default select example"
                                >
                                    <option selected>{{ $item->genders }}</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Agama</label>
                                <select name="religion"
                                    class="form-select"
                                    aria-label="Default select example"
                                >
                                    <option selected>{{ $item->religion }}</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Khonghucu">Khonghucu</option>
                                </select>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Tempat Lahir</label>
                                <input type="text" name="birth_place" class="form-control" value="{{ $item->birth_place }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Tanggal Lahir</label>
                                <input type="text" name="birth_date" class="form-control datepicker1" value="{{ $item->birth_date }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">No. Handphone / WhatsApp</label>
                                <input type="number" name="phone_number" class="form-control" value="{{ $item->phone_number }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Pemilik Kartu Indonesia Pintar (KIP)</label>
                                </div>
                                <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="kip_owner" id="inlineRadio1" value="Ya" {{ $item->kip_owner == "Ya" ? 'checked' : '' }}>
                                <label class="form-check-label" for="inlineRadio1">Ya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="kip_owner" id="inlineRadio2" value="Tidak" {{ $item->kip_owner == "Tidak" ? 'checked' : '' }}>
                                <label class="form-check-label" for="inlineRadio2">Tidak</label>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Wali Kelas</label>
                                <input type="text" class="form-control" value="{{ $item->classroom->user->name }}"/>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                        <div class="mb-3">
                        <div class="card">
                            <div class="card-header">
                                Data Alamat Asal
                            </div>
                            <div class="card-form">
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Alamat</label>
                                <input type="text" name="original_address" class="form-control" value="{{ $item->original_address }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="provinces_id" class="mb-2">Provinsi</label>
                                <select name="origin_provinces_id" id="origin_provinces_id" class="form-select" v-if="provinces" v-model="origin_provinces_id">
                                    <option v-for="province in provinces" :value="province.id">@{{ province.name }}</option>
                                </select>
                                <select v-else class="form-select"></select>
                                <input type="hidden" class="form-select" id="vOriginProvinces" name="vOriginProvinces" value="{{ $item->origin_provinces_id }}">
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="regencies_id" class="mb-2">Kabupaten</label>
                                <select name="origin_regencies_id" id="origin_regencies_id" class="form-select" v-if="regencies" v-model="origin_regencies_id">
                                    <option v-for="regency in regencies" :value="regency.id">@{{ regency.name }}</option>
                                </select>
                                <select v-else class="form-select"></select>
                                <input type="hidden" class="form-select" id="vOriginRegencies" name="vOriginRegencies" value="{{ $item->origin_regencies_id }}">
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="districts_id" class="mb-2">Kecamatan</label>
                                <select name="origin_districts_id" id="origin_districts_id" class="form-select" v-if="districts" v-model="origin_districts_id">
                                    <option v-for="district in districts" :value="district.id">@{{ district.name }}</option>
                                </select>
                                <select v-else class="form-select"></select>
                                <input type="hidden" class="form-select" id="vOriginDistricts" name="vOriginDistricts" value="{{ $item->origin_districts_id }}">
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Kode Pos</label>
                                <input type="number" name="original_postal_code" class="form-control" value="{{ $item->original_postal_code }}"/>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                        <div>
                        <div class="card">
                            <div class="card-header">
                                Data Alamat Orang Tua
                            </div>
                            <div class="card-form">
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Alamat</label>
                                <input type="text" name="parent_address" class="form-control" value="{{ $item->parent_address }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="provinces_id" class="mb-2">Provinsi</label>
                                <select name="parent_provinces_id" id="parent_provinces_id" class="form-select" v-if="parentprovinces" v-model="parent_provinces_id">
                                    <option v-for="province in parentprovinces" :value="province.id">@{{ province.name }}</option>
                                </select>
                                <select v-else class="form-select"></select>
                                <input type="hidden" class="form-select" id="vParentProvinces" name="vParentProvinces" value="{{ $item->parent_provinces_id }}">
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="regencies_id" class="mb-2">Kabupaten</label>
                                <select name="parent_regencies_id" id="parent_regencies_id" class="form-select" v-if="parentregencies" v-model="parent_regencies_id">
                                    <option v-for="regency in parentregencies" :value="regency.id">@{{ regency.name }}</option>
                                </select>
                                <select v-else class="form-select"></select>
                                <input type="hidden" class="form-select" id="vParentRegencies" name="vParentRegencies" value="{{ $item->parent_regencies_id }}">
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="districts_id" class="mb-2">Kecamatan</label>
                                <select name="parent_districts_id" id="parent_districts_id" class="form-select"
                                    v-if="parentdistricts" v-model="parent_districts_id">
                                    <option v-for="district in parentdistricts" :value="district.id">@{{ district.name }}</option>
                                </select>
                                <select v-else class="form-select"></select>
                                <input type="hidden" class="form-select" id="vParentDistricts" name="vParentDistricts" value="{{ $item->parent_districts_id }}">
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Kode Pos</label>
                                <input type="number" name="parent_postal_code" class="form-control" value="{{ $item->parent_postal_code }}"/>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                    </div>
                    <div class="col-lg-6">
                    <div class="d-flex flex-column">
                        <div class="mb-3">
                        <div class="card">
                            <div class="card-header">
                                Biodata Ayah Kandung
                            </div>
                            <div class="card-form">
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Nama Lengkap</label>
                                <input type="text" name="father_name" class="form-control" value="{{ $item->father_name }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Nomor Induk Kependudukan (NIK)</label>
                                <input type="number" name="father_nik" class="form-control" value="{{ $item->father_nik }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Tanggal Lahir</label>
                                <input type="text" name="father_birth_date" class="form-control datepicker2" value="{{ $item->father_birth_date }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Pendidikan Terakhir</label>
                                <select name="father_education"
                                    class="form-select"
                                    aria-label="Default select example"
                                >
                                    <option selected>{{ $item->father_education }}</option>
                                    <option value="Tidak Sekolah">Tidak Sekolah</option>
                                    <option value="Putus SD">Putus SD</option>
                                    <option value="SD / sederajat">SD / sederajat</option>
                                    <option value="SMP / sederajat">SMP / sederajat</option>
                                    <option value="SMA / sederajat">SMA / sederajat</option>
                                    <option value="D1">D1</option>
                                    <option value="D2">D2</option>
                                    <option value="D3">D3</option>
                                    <option value="D4">D4</option>
                                    <option value="S1">S1</option>
                                    <option value="S2">S2</option>
                                    <option value="S3">S3</option>
                                </select>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Pekerjaan</label>
                                <select name="father_job"
                                    class="form-select"
                                    aria-label="Default select example"
                                >
                                    <option selected>{{ $item->father_job }}</option>
                                    <option value="Tidak bekerja">Tidak bekerja</option>
                                    <option value="Nelayan">Nelayan</option>
                                    <option value="Petani">Petani</option>
                                    <option value="Peternak">Peternak</option>
                                    <option value="PNS/TNI/POLRI">PNS/TNI/POLRI</option>
                                    <option value="Karyawan Swasta">Karyawan Swasta</option>
                                    <option value="Pedagang Kecil">Pedagang Kecil</option>
                                    <option value="Pedagang Besar">Pedagang Besar</option>
                                    <option value="Wiraswasta">Wiraswasta</option>
                                    <option value="Wirausaha">Wirausaha</option>
                                    <option value="Buruh">Buruh</option>
                                    <option value="Pensiunan">Pensiunan</option>
                                    <option value="Sudah meninggal">Sudah meninggal</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Penghasilan</label>
                                <select name="father_income"
                                    class="form-select"
                                    aria-label="Default select example"
                                >
                                    <option selected>{{ $item->father_income }}</option>
                                    <option value="Kurang dari Rp. 500.000">Kurang dari Rp. 500.000</option>
                                    <option value="Rp. 500.000 - Rp. 999.999">Rp. 500.000 - Rp. 999.999</option>
                                    <option value="Rp. 1.000.000 - Rp. 1.999.999">Rp. 1.000.000 - Rp. 1.999.999</option>
                                    <option value="Rp. 2.000.000 - Rp. 4.999.999">Rp. 2.000.000 - Rp. 4.999.999</option>
                                    <option value="Rp. 5.000.000 - Rp. 20.000.000">Rp. 5.000.000 - Rp. 20.000.000</option>
                                    <option value="Lebih dari Rp. 20.000.000">Lebih dari Rp. 20.000.000</option>
                                </select>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Nomor Ponsel Ayah</label>
                                <input type="number" name="father_phone_number" class="form-control" value="{{ $item->father_phone_number }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Email Ayah</label>
                                <input type="email" name="father_email" class="form-control" value="{{ $item->father_email }}"/>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                        <div class="mb-3">
                        <div class="card">
                            <div class="card-header">
                                Biodata Ibu Kandung
                            </div>
                            <div class="card-form">
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Nama Lengkap</label>
                                <input type="text" name="mother_name" class="form-control" value="{{ $item->mother_name }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Nomor Induk Kependudukan (NIK)</label>
                                <input type="number" name="mother_nik" class="form-control" value="{{ $item->mother_nik }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Tanggal Lahir</label>
                                <input type="text" name="mother_birth_date" class="form-control datepicker3" value="{{ $item->mother_birth_date }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Pendidikan Terakhir</label>
                                <select name="mother_education"
                                    class="form-select"
                                    aria-label="Default select example"
                                >
                                    <option selected>{{ $item->mother_education }}</option>
                                    <option value="Tidak Sekolah">Tidak Sekolah</option>
                                    <option value="Putus SD">Putus SD</option>
                                    <option value="SD / sederajat">SD / sederajat</option>
                                    <option value="SMP / sederajat">SMP / sederajat</option>
                                    <option value="SMA / sederajat">SMA / sederajat</option>
                                    <option value="D1">D1</option>
                                    <option value="D2">D2</option>
                                    <option value="D3">D3</option>
                                    <option value="D4">D4</option>
                                    <option value="S1">S1</option>
                                    <option value="S2">S2</option>
                                    <option value="S3">S3</option>
                                </select>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Pekerjaan</label>
                                <select name="mother_job"
                                    class="form-select"
                                    aria-label="Default select example"
                                >
                                    <option selected>{{ $item->mother_job }}</option>
                                    <option value="Tidak bekerja">Tidak bekerja</option>
                                    <option value="Nelayan">Nelayan</option>
                                    <option value="Petani">Petani</option>
                                    <option value="Peternak">Peternak</option>
                                    <option value="PNS/TNI/POLRI">PNS/TNI/POLRI</option>
                                    <option value="Karyawan Swasta">Karyawan Swasta</option>
                                    <option value="Pedagang Kecil">Pedagang Kecil</option>
                                    <option value="Pedagang Besar">Pedagang Besar</option>
                                    <option value="Wiraswasta">Wiraswasta</option>
                                    <option value="Wirausaha">Wirausaha</option>
                                    <option value="Buruh">Buruh</option>
                                    <option value="Pensiunan">Pensiunan</option>
                                    <option value="Sudah meninggal">Sudah meninggal</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Penghasilan</label>
                                <select name="mother_income"
                                    class="form-select"
                                    aria-label="Default select example"
                                >
                                    <option selected>{{ $item->mother_income }}</option>
                                    <option value="Kurang dari Rp. 500.000">Kurang dari Rp. 500.000</option>
                                    <option value="Rp. 500.000 - Rp. 999.999">Rp. 500.000 - Rp. 999.999</option>
                                    <option value="Rp. 1.000.000 - Rp. 1.999.999">Rp. 1.000.000 - Rp. 1.999.999</option>
                                    <option value="Rp. 2.000.000 - Rp. 4.999.999">Rp. 2.000.000 - Rp. 4.999.999</option>
                                    <option value="Rp. 5.000.000 - Rp. 20.000.000">Rp. 5.000.000 - Rp. 20.000.000</option>
                                    <option value="Lebih dari Rp. 20.000.000">Lebih dari Rp. 20.000.000</option>
                                </select>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Nomor Ponsel Ibu</label>
                                <input type="number" name="mother_phone_number" class="form-control" value="{{ $item->mother_phone_number }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Email Ibu</label>
                                <input type="email" name="mother_email" class="form-control" value="{{ $item->mother_email }}"/>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                        <div class="mb-2">
                        <div class="card">
                            <div class="card-header">
                                Data Alamat Tinggal
                            </div>
                            <div class="card-form">
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Alamat</label>
                                <input type="text" name="address" class="form-control" value="{{ $item->address }}"/>
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="provinces_id" class="mb-2">Provinsi</label>
                                <select name="now_provinces_id" id="now_provinces_id" class="form-select" v-if="nowprovinces" v-model="now_provinces_id">
                                    <option v-for="province in nowprovinces" :value="province.id">@{{ province.name }}</option>
                                </select>
                                <select v-else class="form-select"></select>
                                <input type="hidden" class="form-select" id="vNowProvinces" name="vNowProvinces" value="{{ $item->now_provinces_id }}">
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="regencies_id" class="mb-2">Kabupaten</label>
                                <select name="now_regencies_id" id="now_regencies_id" class="form-select" v-if="nowregencies" v-model="now_regencies_id">
                                    <option v-for="regency in nowregencies" :value="regency.id">@{{ regency.name }}</option>
                                </select>
                                <select v-else class="form-select"></select>
                                <input type="hidden" class="form-select" id="vNowRegencies" name="vNowRegencies" value="{{ $item->now_regencies_id }}">
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="districts_id" class="mb-2">Kecamatan</label>
                                <select name="now_districts_id" id="now_districts_id" class="form-select"
                                    v-if="nowdistricts" v-model="now_districts_id">
                                    <option v-for="district in nowdistricts" :value="district.id">@{{ district.name }}</option>
                                </select>
                                <select v-else class="form-select"></select>
                                <input type="hidden" class="form-select" id="vNowDistricts" name="vNowDistricts" value="{{ $item->now_districts_id }}">
                                </div>
                            </div>
                            <div class="list-form">
                                <div class="form-group">
                                <label for="name" class="mb-2">Kode Pos</label>
                                <input type="number" name="postal_code" class="form-control" value="{{ $item->postal_code }}"/>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                        <div class="mt-2 mb-3">
                        <button type="submit" class="btn btn-primary w-100">
                            Simpan Data
                            </button>
                        </div>
                    </div>
                    </div>
                </div>
                {{-- <div class="card">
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
                                    >NISN</label
                                >
                                <input type="number" name="nisn" class="form-control" value="{{ $item->nisn }}"/>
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
                                    >Nomor HP</label
                                >
                                <input type="number" name="phone_number" class="form-control" value="{{ $item->phone_number }}"/>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <div class="form-group">
                                <label for="status" class="mb-2">Kelas</label>
                                    <select name="class_rooms_id"
                                        class="form-select"
                                        aria-label="Default select example"
                                    >
                                        <option value="{{ $item->classroom->name }}" selected>{{ $item->classroom->name }}</option>
                                        @foreach ($classrooms as $classroom)
                                            <option value="{{ $classroom->id }}">{{ $classroom->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <div class="form-group">
                                <label for="title" class="mb-2"
                                    >Alamat Tinggal</label
                                >
                                <input type="text" name="address" class="form-control" value="{{ $item->address }}"/>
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
                </div>     --}}
            </form>
        </div>
    </div>
@endsection

@push('addon-script')
    <script src="/vendor/vue/vue.js"></script>
    <script src="https://unpkg.com/vue-toasted"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="/vendor/gijgo/js/gijgo.js"></script>
    <script>
      $(document).ready(function () {
        $(".datepicker1").datepicker({
          uiLibrary: "bootstrap4",
          format: 'yyyy-mm-dd',
          icons: {
            rightIcon: '<img src="/images/icon_date.png" />',
          },
        });
      });
    </script>
    <script>
      $(document).ready(function () {
        $(".datepicker2").datepicker({
          uiLibrary: "bootstrap4",
          format: 'yyyy-mm-dd',
          icons: {
            rightIcon: '<img src="/images/icon_date.png" />',
          },
        });
      });
    </script>
    <script>
      $(document).ready(function () {
        $(".datepicker3").datepicker({
          uiLibrary: "bootstrap4",
          format: 'yyyy-mm-dd',
          icons: {
            rightIcon: '<img src="/images/icon_date.png" />',
          },
        });
      });
    </script>
    <script>
      var locations = new Vue ({
        el: "#locations",
        mounted() {
          AOS.init();
          this.getProvincesData();
          if($('#vOriginRegencies').val() != ''){
           this.getRegenciesData();
          }
          if($('#vOriginDistricts').val() != ''){
           this.getDistrictsData();
          }
          this.getParentProvincesData();
          if($('#vParentRegencies').val() != ''){
           this.getParentRegenciesData();
          }
          if($('#vParentDistricts').val() != ''){
           this.getParentDistrictsData();
          }
          this.getNowProvincesData();
          if($('#vNowRegencies').val() != ''){
           this.getNowRegenciesData();
          }
          if($('#vNowDistricts').val() != ''){
           this.getNowDistrictsData();
          }
        },
        data: {
          provinces: null,
          regencies: null,
          districts: null,
          parentprovinces: null,
          parentregencies: null,
          parentdistricts: null,
          nowprovinces: null,
          nowregencies: null,
          nowdistricts: null,
          origin_provinces_id: $('#vOriginProvinces').val(),
          origin_regencies_id: $('#vOriginRegencies').val(),
          origin_districts_id: $('#vOriginDistricts').val(),
          parent_provinces_id: $('#vParentProvinces').val(),
          parent_regencies_id: $('#vParentRegencies').val(),
          parent_districts_id: $('#vParentDistricts').val(),
          now_provinces_id: $('#vNowProvinces').val(),
          now_regencies_id: $('#vNowRegencies').val(),
          now_districts_id: $('#vNowDistricts').val()
        },
        methods: {
          getProvincesData() {
            var self = this;
            axios.get('{{ route('api-provinces') }}')
              .then(function(response){
                self.provinces = response.data;
              })
          },
          getRegenciesData() {
            var self = this;
            axios.get('{{ url('api/regencies') }}/' + self.origin_provinces_id)
              .then(function(response){
                self.regencies = response.data;
              })
          },
          getDistrictsData() {
            var self = this;
            axios.get('{{ url('api/districts') }}/' + self.origin_regencies_id)
              .then(function(response){
                self.districts = response.data;
              })
          },
          getParentProvincesData() {
            var self = this;
            axios.get('{{ route('api-provinces') }}')
              .then(function(response){
                self.parentprovinces = response.data;
              })
          },
          getParentRegenciesData() {
            var self = this;
            axios.get('{{ url('api/regencies') }}/' + self.parent_provinces_id)
              .then(function(response){
                self.parentregencies = response.data;
              })
          },
          getParentDistrictsData() {
            var self = this;
            axios.get('{{ url('api/districts') }}/' + self.parent_regencies_id)
              .then(function(response){
                self.parentdistricts = response.data;
              })
          },
          getNowProvincesData() {
            var self = this;
            axios.get('{{ route('api-provinces') }}')
              .then(function(response){
                self.nowprovinces = response.data;
              })
          },
          getNowRegenciesData() {
            var self = this;
            axios.get('{{ url('api/regencies') }}/' + self.now_provinces_id)
              .then(function(response){
                self.nowregencies = response.data;
              })
          },
          getNowDistrictsData() {
            var self = this;
            axios.get('{{ url('api/districts') }}/' + self.now_regencies_id)
              .then(function(response){
                self.nowdistricts = response.data;
              })
          },
        },
        watch: {
          origin_provinces_id: function(val, oldVal) {
            this.regencies_id = null;
            this.getRegenciesData();
          },
          origin_regencies_id: function(val, oldVal) {
            this.districts_id = null;
            this.getDistrictsData();
          },
          parent_provinces_id: function(val, oldVal) {
            this.regencies_id = null;
            this.getParentRegenciesData();
          },
          parent_regencies_id: function(val, oldVal) {
            this.districts_id = null;
            this.getParentDistrictsData();
          },
          now_provinces_id: function(val, oldVal) {
            this.regencies_id = null;
            this.getNowRegenciesData();
          },
          now_regencies_id: function(val, oldVal) {
            this.districts_id = null;
            this.getNowDistrictsData();
          }
        }
      });
    </script>
@endpush

@push('addon-style')
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ url('/vendor/gijgo/css/gijgo.min.css') }}">
@endpush