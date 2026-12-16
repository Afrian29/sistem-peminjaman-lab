<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    <style>
      @media (max-width: 991.98px) {
          .navbar .container-fluid {
              display: grid;
              grid-template-columns: 48px 1fr 48px;
              align-items: center;
          }
          .panjang-btn{
            width: 50px;
          }
          .navbar-toggler {
              width: 35px;
              height: 35px;
              padding: 0;
              grid-column: 1;
              grid-row: 1;
              justify-self: start;
          }
          .navbar-toggler-icon {
            width: 22px;
            height:22px; 
              background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='white' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
          }

          .navbar-brand {
              grid-column: 2;
              grid-row: 1;
              justify-self: center;
              margin: 0 !important;
          }

          .navbar-collapse {
              grid-column: 1 / -1;
              grid-row: 2;
              width: 100%;
          }

          .logo-lab {
              max-width: 180px;
          }
      }
        body, html{
            font-family: "Lato", sans-serif;
            font-weight: 400;
            font-style: normal;
            height: 100%;
            margin: 0;
            overflow-x: hidden;
            padding-top: 50px !important;
            position: relative;
        }
        h1{
          font-weight: 900 !important;
        }
        .logo-lab{
            display: block;
            width: 100%;
            max-width: 210px;
            height: auto;
            object-fit: contain;
        }
        .red-bg{
          background-color: #D31F28 !important;
          color: white !important;
        }
        thead th {
          background-color: #D31F28 !important;
          color: white !important;
          font-weight: bold !important;
        }
        .red-tx{
          color: #D31F28 !important;
        }
        .red-border{
          border-color: #D31F28!important;
        }
        .pink-hover:hover{
          background-color: #FEF2F2!important;
          color: #D31F28!important;
        }
        .hoverbtn:hover{
          background-color: #FEF2F2!important;
          color: #D31F28!important;
        }
        .pink-hover{
          border-radius: 6px !important;
        }
        .nav-link.active{
          border: 1px solid  rgba(255, 255, 255, 0.45);
          border-radius: 8px !important;
          background-color: rgba(255, 110, 110, 0.2);;
          backdrop-filter: blur(8px) !important;
          -webkit-backdrop-filter: blur(8px);
          width: 100%;
          max-width: 210px;
          height: auto;
          object-fit: contain;
        }
    </style>
    <title>Laboratorium Komputer</title>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNavDropdown" data-bs-offset="76" tabindex="0">
  <!-- header Navbar -->
  <nav class="navbar navbar-expand-lg bg-white fixed-top shadow-sm py-3 px-2 px-lg-3" style="min-height:76px;">
    <div class="container-fluid">
      <a class="navbar-brand" href="#profil">
        <img src="{{asset('img/jtifmerah.png')}}" alt="Logo UNG" class="logo-lab">
      </a>
      <button class="navbar-toggler red-bg" style="border-color: white !important;" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavDropdown">
        <ul class="navbar-nav ms-auto gap-lg-3 fw-semibold">
          <li class="nav-item">
            <a class="nav-link pink-hover" href="#lab" aria-current="page">Lab</a>
          </li>
          <li class="nav-item">
            <a class="nav-link pink-hover" href="#alur" aria-current="page">Alur</a>
          </li>
          <li class="nav-item">
            <a class="nav-link pink-hover" href="#profil" aria-current="page">Profil</a>
          </li>
          <li class="nav-item d-flex align-items-center">
            <a class="btn red-bg px-3 py-1" href="{{route('login')}}">Login</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

<!-- main content -->
  <!-- content 1-->
  <section id="lab" class="py-5 bg-body">
    <div class="container">
      <div class="app-content-header">
        <div class="container">
          <h1 class="mb-0 flex text-center">
            Kesediaan Lab
          </h1>
          <div class="d-flex flex-sm-row gap-2 py-4 justify-content-center">
            <a class="btn red-bg px-3 py-2 rounded-4" style="min-width: 200px;" href="{{route('login')}}">Ajukan Peminjaman</a>
            <a class="btn red-border hoverbtn px-3 py-2 rounded-4" style="min-width: 200px;" href="#alur">Alur Peminjaman</a>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <div class="border rounded-2 overflow-auto">
            <table border="0" class="table table-bordered text-center align-middle mb-0">
              <thead>
                <tr>
                  <th>Lab</th>
                  <th>Status</th>
                  <th>Kelas</th>
                  <th>Mata Kuliah</th>
                  <th>Waktu</th>
                  <th>Lokasi</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($lab as $i)
                @php
                  $peminjaman = $i->peminjamans->sortByDesc('created_at')->first();
                @endphp
                <tr>
                  <td>{{$i?->nama_lab}}</td>
                  <td>
                    @if ($i->status->value === 'maintenance')
                    <div class="btn btn-warning">
                      Maintenance
                    </div>
                    @elseif ($peminjaman?->status === 'disetujui')
                    <div class="btn btn-primary">
                      Sedang Digunakan
                    </div>
                    @elseif($peminjaman?->status === 'pending')
                    <div class="btn btn-primary">
                      Sedang Digunakan
                    </div>
                    @else
                    <div class="btn btn-success">
                      Tersedia
                    </div>
                    @endif
                  </td>
                  <td>{{$peminjaman?->user?->kelas_jurusan}}</td>
                  <td>{{$peminjaman?->keperluan}}</td>
                  <td>{{$peminjaman?->jam_mulai}} - {{$peminjaman?->jam_selesai}}</td>
                  <td>{{$i?->lokasi}}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- content 2 -->
  <section id="alur" class="py-5 bg-body">
    <div class="container">
      <div class="text-center mb-4">
        <h1 class="mb-2">Alur Peminjaman</h1>
        <p class="text-secondary mb-0">Bingung dengan langkah-langkah peminjaman laboratorium komputer?</p>
        <p class="text-secondary mb-0">ini dia 6 langkah peminjaman lab</p>
      </div>

      <div class="card">
        <div class="card-body">
          <div class="row g-3">
            <!-- Langkah 1 -->
            <div class="col-md-6 col-lg-4">
              <div class="border rounded-2 p-3 h-100 pink-hover">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <div class="red-bg px-3 py-1 rounded-4">1</div>
                  <b>Login ke Akunmu</b>
                </div>
                <p class="mb-0">
                  Masuk menggunakan akun mahasiswa terdaftar untuk melihat ruang lab yang sedang tersedia.
                </p>
              </div>
            </div>

            <!-- Langkah 2 -->
            <div class="col-md-6 col-lg-4">
              <div class="border rounded-2 p-3 h-100 pink-hover">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <div class="red-bg px-3 py-1 rounded-4">2</div>
                  <b>Kirim Pengajuan</b>
                </div>
                <p class="mb-0">
                  Klik <b>Ajukan Baru</b>, isi pilihan lab, mata kuliah, serta jam pemakaian, lalu kirim pengajuanmu.
                </p>
              </div>
            </div>

            <!-- Langkah 3 -->
            <div class="col-md-6 col-lg-4">
              <div class="border rounded-2 p-3 h-100 pink-hover">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <div class="red-bg px-3 py-1 rounded-4">3</div>
                  <b>Tunggu ACC Aslab</b>
                </div>
                <p class="mb-0">
                  Tunggu sebentar sampai Asisten Lab memverifikasi dan menyetujui pengajuanmu.
                </p>
              </div>
            </div>

            <!-- Langkah 4 -->
            <div class="col-md-6 col-lg-4">
              <div class="border rounded-2 p-3 h-100 pink-hover">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <div class="red-bg px-3 py-1 rounded-4">4</div>
                  <b>Ambil Kunci dan Upload Bukti</b>
                </div>
                <p class="mb-0">
                  Taruh KTM fisik di meja depan <b>Ruang Server (Lantai 3)</b>, ambil kuncinya, lalu kirim foto bukti di sistem.
                </p>
              </div>
            </div>

            <!-- Langkah 5 -->
            <div class="col-md-6 col-lg-4">
              <div class="border rounded-2 p-3 h-100 pink-hover">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <div class="red-bg px-3 py-1 rounded-4">5</div>
                  <b>Gunakan Ruang Lab</b>
                </div>
                <p class="mb-0">
                  Gunakan lab hingga mata kuliah atau kegiatanmu selesai. Tetap jaga kebersihan dan kerapian perangkat ya!
                </p>
              </div>
            </div>

            <!-- Langkah 6 -->
            <div class="col-md-6 col-lg-4">
              <div class="border rounded-2 p-3 h-100 pink-hover">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <div class="btn btn-success px-3 py-1 rounded-4">6</div>
                  <b>Kembalikan Kunci dan Selesai</b>
                </div>
                <p class="mb-0">
                  Kembalikan kunci ke tempat semula, ambil KTM-mu, lalu kirim foto bukti pengembalian dan catatan kondisi lab. Beres!
                </p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>
   <!-- content 3 -->
  <section id="profil" class="pb-3 bg-body">
    <div class="container">
      <div class="row g-0 align-items-center">
        <div class="col-lg-7">
          <h1 class="red-tx">Peminjaman Lab Komputer</h1>
          <h1>Tanpa antre di Ruangan Server</h1>
          <p>Sistem Informasi Peminjaman Lab Komputer, Kampus 4 Universitas Negeri Gorontalo.</p>
        </div>
        <div class="col-lg-5">
          <!-- nanti mo taruh gambar, after semua isi homepage so jadi -->
           <p>ceritanya ini foto lab</p>
          <img src="{{asset('img/maksudnyainilab.jpeg')}}" alt="Laboratorium Komputer" class="img-fluid rounded-3">
        </div>
      </div>
    </div>
  </section>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>