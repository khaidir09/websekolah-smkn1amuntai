<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    @stack('prepend-style')
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
    />
    <link rel="stylesheet" href="{{ url('/style/main.css') }}" />
    <link rel="stylesheet" href="{{ url('/vendor/bootstrap/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.0/css/dataTables.bootstrap5.min.css"/>
    <link
        href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@400;500;700&display=swap"
        rel="stylesheet"
    />
    @stack('addon-style')

    <title>@yield('title')</title>
  </head>
  <body>
    <div class="page-dashboard">
      <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        <div class="bg-white" id="sidebar-wrapper">
          <div
            class="sidebar-heading text-center py-4 primary-text fs-4 fw-bold text-uppercase"
          >
            <img src="/images/logo-footer.png" alt="" />
          </div>
          <div class="list-group list-group-flush my-3">
            <a
              href="{{ route('admin-dashboard') }}"
              class="list-group-item list-group-item-action bg-transparent second-text {{ (request()->is('admin')) ? 'fw-bold' : '' }}"
              >Dashboard</a
            >
            @if(Auth::user()->status != 'OSIS')
            <a
              href="#collapseTentang"
              class="list-group-item list-group-item-action bg-transparent second-text dropdown-toggle {{ (request()->is(['admin/informasi-umum*', 'admin/sejarah*', 'admin/sarana*', 'admin/prestasi*', 'admin/organisasi*', 'admin/kompetensi*', 'admin/guru*', 'admin/mata-pelajaran*', 'admin/ekstrakurikuler*', 'admin/tas*', 'admin/siswa*', 'admin/classroom*'])) ? 'fw-bold' : '' }}"
              data-bs-toggle="collapse"
              aria-expanded="false"
              role="button"
              aria-controls="collapseTentang"
              >Tentang Sekolah</a
            >
            <ul class="collapse list-unstyled" id="collapseTentang">
              <li>
                <a href="{{ route('dashboard-informasi-umum') }}">Informasi Umum</a>
              </li>
              <li>
                <a href="{{ route('sejarah.index') }}">Sejarah</a>
              </li>
              <li>
                <a href="{{ route('dashboard-sarana') }}">Sarana & Prasarana</a>
              </li>
              <li>
                <a href="{{ route('prestasi.index') }}">Prestasi</a>
              </li>
              <li>
                <a href="{{ route('organisasi.index') }}">Struktur Organisasi</a>
              </li>
              <li>
                <a href="{{ route('dashboard-kompetensi') }}">Kompetensi Keahlian</a>
              </li>
              <li>
                <a href="{{ route('guru.index') }}">Guru</a>
              </li>
              <li>
                <a href="{{ route('tas.index') }}">TAS</a>
              </li>
              <li>
                <a href="{{ route('siswa.index') }}">Siswa</a>
              </li>
              <li>
                <a href="{{ route('classroom.index') }}">Ruang Kelas</a>
              </li>
              <li>
                <a href="{{ route('mata-pelajaran.index') }}">Mata Pelajaran</a>
              </li>
              <li>
                <a href="{{ route('ekstrakurikuler.index') }}">Ekstrakurikuler</a>
              </li>
            </ul>
            @endif
            <a
              href="#collapsePublikasi"
              class="list-group-item list-group-item-action bg-transparent second-text dropdown-toggle {{ (request()->is(['admin/berita*', 'admin/banner*', 'admin/informasi*', 'admin/download*', 'admin/agenda*', 'admin/galeri-video*'])) ? 'fw-bold' : '' }}"
              data-bs-toggle="collapse"
              aria-expanded="false"
              role="button"
              aria-controls="collapsePublikasi"
              >Publikasi</a
            >
            <ul class="collapse list-unstyled" id="collapsePublikasi">
              <li>
                <a href="{{ route('informasi.index') }}">Informasi Sekolah</a>
              </li>
              <li>
                <a href="{{ route('berita.index') }}">Berita Sekolah</a>
              </li>
              @if(Auth::user()->status != 'OSIS')
              <li>
                <a href="{{ route('banner.index') }}">Banner</a>
              </li>
              <li>
                <a href="{{ route('download.index') }}">Download</a>
              </li>
              <li>
                <a href="{{ route('agenda.index') }}">Agenda</a>
              </li>
              <li>
                <a href="{{ route('galeri-video.index') }}">Galeri Video</a>
              </li>
              @endif
            </ul>
            @if(Auth::user()->status != 'OSIS')
            <a
              href="{{ route('user.index') }}"
              class="list-group-item list-group-item-action bg-transparent second-text {{ (request()->is('admin/user*')) ? 'fw-bold' : '' }}"
              >Pengguna</a
            >
            <a
              href="{{ route('dashboard-saran-index') }}"
              class="list-group-item list-group-item-action bg-transparent second-text {{ (request()->is('admin/saran')) ? 'fw-bold' : '' }}"
              >Keluhan & Saran</a
            >
            @endif
            <a
              href="{{ route('logout') }}"
              onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
              class="list-group-item list-group-item-action bg-transparent text-danger fw-bold"
              >Keluar</a
            >
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
          </div>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">
          <nav class="navbar navbar-expand-lg navbar-light py-4 px-4">
            <div class="d-flex align-items-center">
              <i
                class="fas fa-align-left primary-text fs-4 me-3"
                id="menu-toggle"
              ></i>
              <h2 class="fs-2 m-0">Menu</h2>
            </div>

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
              <li class="nav-item">
                @if(Auth::user()->avatar != null)
                  <img
                      src="{{Storage::url(Auth::user()->avatar)}}"
                      class="rounded-circle profile-picture"
                  />
                @else
                  <img
                    src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}"
                    class="rounded-circle profile-picture"
                  />
                @endif
                {{ Auth::user()->name }}
              </li>
            </ul>
          </nav>

          {{-- Content --}}
          @yield('content')

        </div>
      </div>
    </div>
    @stack('prepend-script')
    <script src="{{ url('/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('/vendor/jquery/jquery-3.6.0.js') }}"></script>
    <script src="{{ url('/script/navbar-scroll.js') }}"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.12.0/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.12.0/js/dataTables.bootstrap5.min.js"></script>
    <script>
      var el = document.getElementById("wrapper");
      var toggleButton = document.getElementById("menu-toggle");

      toggleButton.onclick = function () {
        el.classList.toggle("toggled");
      };
    </script>
    @stack('addon-script')
  </body>
</html>
