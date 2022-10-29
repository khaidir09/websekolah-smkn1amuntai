<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Informasi Sekolah</title>
    @include('includes.style')

    @livewireStyles

</head>
<body>
    <main>
        @include('includes.navbar')

        <div class="page-content">
            <section class="section-informasi">
                <div class="container-fluid background-judul-halaman">
                    <div class="text-center">
                        <div class="judul-halaman py-4">
                        <h3>Informasi Sekolah</h3>
                        </div>
                    </div>
                </div>
                <livewire:informations></livewire:informations>              
            </section>
        </div>


        @include('includes.footer')
        @include('includes.script')
    </main>

    @livewireScripts
    
</body>
</html>