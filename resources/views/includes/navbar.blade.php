<nav
    class="navbar navbar-custom navbar-expand-lg navbar-light py-3 fixed-top navbar-fixed-top"
>
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand">
          <img src="{{ asset('images/logo-gambar.png') }}" alt="Logo" height="50" />
        </a>
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarScroll" aria-controls="navbarScroll"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarScroll">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 navbar-nav-scroll">
            <li class="nav-item">
                <a class="nav-link {{ (request()->is('/')) ? 'active' : '' }}" aria-current="page" href="{{ route('home') }}"
                >Beranda</a
                >
            </li>
            <li class="nav-item dropdown">
                <a
                class="nav-link dropdown-toggle {{ (request()->is(['sambutan*','sejarah*', 'akreditasi*', 'visi-misi*', 'lambang*', 'jam-kalender-sekolah*', 'sarana*', 'prestasi-sekolah', 'struktur*', 'tenaga-pendidik*', 'tenaga-administrasi*', 'program-keahlian*', 'tata-tertib*'])) ? 'active' : '' }}"
                href="#"
                id="navbarDropdown"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                >
                Tentang Sekolah
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li>
                    <a class="dropdown-item" href="{{ route('sambutan') }}"
                    >Sambutan Kepala Sekolah</a
                    >
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('sejarah') }}"
                    >Sejarah Sekolah</a
                    >
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('akreditasi') }}"
                    >Akreditasi Sekolah</a
                    >
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('visi-misi') }}"
                    >Visi Misi Sekolah</a
                    >
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('lambang') }}"
                    >Lambang & Lagu Mars Sekolah</a
                    >
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('kalender') }}"
                    >Jam Sekolah & Kalender Akademik</a
                    >
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('sarana') }}"
                    >Sarana & Prasarana</a
                    >
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('prestasi') }}">Prestasi</a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('struktur') }}"
                    >Struktur Organisasi</a
                    >
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('program-keahlian') }}"
                    >Program Keahlian</a
                    >
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('tata-tertib') }}"
                    >Tata Tertib Sekolah</a
                    >
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('tenaga-pendidik') }}">Tenaga Pendidik</a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('tenaga-administrasi') }}"
                    >Tenaga Administrasi Sekolah</a
                    >
                </li>
                </ul>
            </li>
            <li class="nav-item dropdown">
                <a
                class="nav-link dropdown-toggle {{ (request()->is(['informasi*', 'berita*', 'detail-informasi*', 'detail-berita*', 'agenda*', 'download*', 'galeri-video*'])) ? 'active' : '' }}"
                href="#"
                id="navbarDropdown"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                >
                Publikasi
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                  <li>
                      <a class="dropdown-item" href="{{ route('informasi') }}"
                      >Informasi Sekolah</a
                      >
                  </li>
                  <li>
                      <a class="dropdown-item" href="{{ route('berita') }}">Berita Sekolah</a>
                  </li>
                  <li>
                      <a class="dropdown-item" href="{{ route('agenda') }}">Agenda Sekolah</a>
                  </li>
                  <li>
                      <a class="dropdown-item" href="{{ route('download') }}">Download</a>
                  </li>
                  <li>
                      <a class="dropdown-item" href="{{ route('galeri-video') }}">Galeri Video</a>
                  </li>
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ (request()->is('e-learning*')) ? 'active' : '' }}" aria-current="page" href="{{ route('e-learning') }}"
                >E-Learning</a
                >
            </li>
            </ul>
            <form class="d-flex">
            @guest
              <a
                href="{{ route('login') }}"
                class="btn btn-primary nav-link text-white px-5"
                >
                <h6>Masuk</h6>
              </a>
            @endguest
            @auth
              <!-- Desktop Menu -->
            <ul class="navbar-nav d-none d-lg-flex">
              <li class="nav-item dropdown">
                <a href="#" class="nav-link" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                  @if(Auth::user()->avatar != null)
                    <img src="{{Storage::url(Auth::user()->avatar)}}" class="rounded-circle mr-2 profile-picture">
                  @else
                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" class="rounded-circle mr-2 profile-picture">
                  @endif
                  <div class="d-lg-none d-xl-inline-block">
                    {{ Auth::user()->name }}
                  </div>
                </a>
                <div class="dropdown-menu">
                  @if (Auth::user()->status == 'Admin')
                      <a href="{{ route('admin-dashboard') }}" class="dropdown-item">Dashboard</a>
                  @elseif (Auth::user()->status == 'Guru')
                      <a href="{{ route('dashboard-akun-saya') }}" class="dropdown-item">Akun Saya</a>
                  @elseif (Auth::user()->status == 'Siswa')
                      <a href="{{ route('siswa-dashboard') }}" class="dropdown-item">Dashboard</a>
                  @elseif (Auth::user()->status == 'TAS')
                      <a href="{{ route('tas-akun-saya') }}" class="dropdown-item">Akun Saya</a>
                  @endif
                  <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="dropdown-item">Keluar</a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                      @csrf
                  </form>                  
                </div>
              </li>
              
            </ul>
          <!-- Mobile Menu -->
            <ul class="navbar-nav d-block d-lg-none">
              <li class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" id="navbarDropdown" role="button" data-bs-toggle="dropdown" style="color: #df0000">
                  {{ Auth::user()->name }}
                </a>
                <div class="dropdown-menu">
                  @if (Auth::user()->status == 'Admin')
                      <a href="{{ route('admin-dashboard') }}" class="dropdown-item">Dashboard</a>
                  @elseif (Auth::user()->status == 'Guru')
                      <a href="{{ route('dashboard-akun-saya') }}" class="dropdown-item">Akun Saya</a>
                  @elseif (Auth::user()->status == 'Siswa')
                      <a href="{{ route('siswa-akun-saya') }}" class="dropdown-item">Akun Saya</a>
                  @elseif (Auth::user()->status == 'TAS')
                      <a href="{{ route('tas-akun-saya') }}" class="dropdown-item">Akun Saya</a>
                  @endif
                  <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="dropdown-item">Keluar</a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                      @csrf
                  </form>
                </div>
              </li>
            </ul>
            @endauth
            </form>
        </div>
    </div>
</nav>