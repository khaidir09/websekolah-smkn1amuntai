@extends('layouts.app')

@section('title')
    Tata Tertib Sekolah
@endsection

@section('content')
    <div class="page-content">
      <section class="section-sambutan">
        @foreach ($rules as $rule)
        <div class="container-fluid background-judul-halaman">
          <div class="text-center">
            <div class="judul-halaman py-4">
              <h3>Tata Tertib Sekolah</h3>
            </div>
          </div>
        </div>
          <div class="container">
            <iframe src="{{ asset('storage/' . $rule->document) }}" height="720" class="w-100"></iframe>
          </div>
        @endforeach
      </section>
    </div>
@endsection