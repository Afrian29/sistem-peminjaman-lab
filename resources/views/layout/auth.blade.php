<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        .red-bg {
            background-color: #D31F28 !important;
            color: white !important;
        }

        .red-tx {
            color: #D31F28 !important;
        }
    </style>
</head>

<body>
    <div class="login">
        <div class="login-brand" style="background-color: #D31F28 !important;">
            <div>
                <p class="brand-name">Peminjaman Lab TES</p>
                <p class="brand-campus">Kampus 4 Universitas Negeri Gorontalo</p>
            </div>

            <div class="brand-mid">
                <p class="brand-headline">Peminjaman Lab Komputer tanpa antre di Ruangan Server</p>
                <p class="brand-copy">Ajukan sesuai jadwal tetap kelas atau di luar jadwal, pantau persetujuan Aslab,
                    dan catat pengambilan kunci dengan rapi.</p>
            </div>

            <p class="brand-foot">Sistem Informasi Peminjaman Lab Komputer</p>
            <a href="{{route('welcome')}}" style="text-decoration: none!important;"><button type="button"
                    class="btn btn-primary"
                    style="text-decoration: none !important; background-color: white !important; color:#D31F28"><i
                        class="bi bi-house-fill"></i>Home</button></a>
            <p class="brand-tagline">Sistem Informasi Peminjaman Lab Komputer, Kampus 4 Universitas Negeri Gorontalo.
            </p>
        </div>

        <main class="login-form">
            @yield('content')
        </main>
    </div>

    @yield('script')
</body>

</html>