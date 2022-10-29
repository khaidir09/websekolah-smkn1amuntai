@extends('layouts.app')

@section('title')
    E-Learning
@endsection

@section('content')
    <div class="page-content">
        <section class="section-lambang">
            <div class="container-fluid background-judul-halaman">
                <div class="text-center">
                    <div class="judul-halaman py-4">
                    <h3>E-Learning</h3>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-lg-4 mb-3">
                        <div class="card">
                            <h5 class="card-header">A. Muatan Nasional</h5>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    @foreach ($data as $course)
                                        <li>
                                            <a href="{{ route('detail-e-learning', $course->id) }}">
                                                {{ $course->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-4 mb-3">
                        <div class="card">
                            <h5 class="card-header">
                                B. Muatan Kewilayahan
                            </h5>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    @foreach ($item as $course)
                                        <li>
                                            <a href="{{ route('detail-e-learning', $course->id) }}">
                                                {{ $course->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-4 mb-3">
                        <div class="card">
                            <h5 class="card-header">
                                C. Muatan Kejuruan
                            </h5>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    @foreach ($materi as $course)
                                        <li>
                                            <a href="{{ route('detail-e-learning', $course->id) }}">
                                                {{ $course->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-4 mb-3">
                        <div class="card">
                            <h5 class="card-header">
                                C3. Kompetensi Keahlian
                            </h5>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    @foreach ($mapel as $course)
                                        <li>
                                            <a href="{{ route('detail-e-learning', $course->id) }}">
                                                {{ $course->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection