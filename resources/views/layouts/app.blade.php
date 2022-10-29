<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Sekolah SMK favorit di Hulu Sungai Utara yang memiliki 6 kompetensi keahlian dan banyak prestasi.">
    <meta name="keywords" content="SMK, Multimedia, DKV, Farmasi, TKJ, SMK Favorit Kalsel">
    <meta property="og:description" content="Sekolah Menengah Kejuruan favorit di Hulu Sungai Utara yang memiliki 6 kompetensi keahlian dan banyak prestasi.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    @stack('prepend-style')
    @include('includes.style')
    @stack('addon-style')

    <title>@yield('title')</title>
  </head>
  <body>
    
    @include('includes.navbar')

    @yield('content')
    
    @include('includes.footer')

    @stack('prepend-script')
    @include('includes.script')
    @stack('addon-script')

  </body>
</html>