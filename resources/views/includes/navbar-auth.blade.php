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
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="{{ route('home') }}"
                >Beranda</a
                >
            </li>
            <li class="nav-item dropdown">
                <a
                class="nav-link dropdown-toggle"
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
                class="nav-link dropdown-toggle"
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
                <a class="nav-link" aria-current="page" href="{{ route('e-learning') }}"
                >E-Learning</a
                >
            </li>
            </ul>
        </div>
    </div>
</nav>