<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
    rel="stylesheet">
  <style>
    @media (max-width: 991.98px) {
      .navbar .container-fluid {
        display: grid;
        grid-template-columns: 48px 1fr 48px;
        align-items: center;
      }

      .panjang-btn {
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
        height: 22px;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='white' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
      }

      .navbar-brand {
        grid-column: 2;
        grid-row: 1;
        justify-self: center;
        margin: 0 !important;
      }

      .offcanvas {
        width: min(68vw, 240px) !important;
      }

      .offcanvas .navbar-nav {
        gap: 0.25rem;
      }

      .offcanvas .nav-link {
        padding: 0.65rem 0.5rem;
        border-radius: 0.5rem;
      }

      .logo-lab {
        max-width: 180px;
      }
    }

    body,
    html {
      font-family: "Lato", sans-serif;
      font-weight: 400;
      font-style: normal;
      margin: 0;
      padding-top: 50px !important;
      position: relative;
      overflow-x: clip;
    }

    #lab {
      overflow-x: clip;
    }

    #lab .container {
      margin-inline: auto;
    }

    #lab .row {
      margin-inline: 0;
    }

    footer {
      width: 100%;
    }

    footer .container {
      width: 100%;
      max-width: none;
      padding-inline: clamp(1rem, 4vw, 4rem);
    }

    h1 {
      font-weight: 900 !important;
    }

    .logo-lab {
      display: block;
      width: 100%;
      max-width: 210px;
      height: auto;
      object-fit: contain;
    }

    .red-bg {
      background-color: #D31F28 !important;
      color: white !important;
    }

    thead th {
      background-color: #D31F28 !important;
      color: white !important;
      font-weight: bold !important;
    }

    .red-tx {
      color: #D31F28 !important;
    }

    .red-border {
      border-color: #D31F28 !important;
    }

    .pink-hover:hover {
      background-color: #FEF2F2 !important;
      color: #D31F28 !important;
    }

    .hoverbtn:hover {
      background-color: #FEF2F2 !important;
      color: #D31F28 !important;
    }

    .pink-hover {
      border-radius: 6px !important;
    }

    .nav-link.active {
      border: 1px solid rgba(255, 255, 255, 0.45);
      border-radius: 8px !important;
      background-color: rgba(255, 110, 110, 0.2);
      backdrop-filter: blur(8px) !important;
      -webkit-backdrop-filter: blur(8px);
      width: 100%;
      max-width: 210px;
      height: auto;
      object-fit: contain;
    }

    .head-tag {
      font-weight: 900 !important;
      color: gray !important;
    }

    .body-tag {
      font-size: small !important;
      font-weight: 500 !important;
    }

    .card-pak-azhar {
      width: 100%;
      margin-right: 0;
    }

    @media (max-width: 991.98px) {
      .card-pak-azhar .border-end {
        border-right: 0 !important;
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 1rem;
        margin-bottom: 1rem;
      }
    }

    .tombol-utama {
      min-width: 200px;
    }

    @media (max-width: 575.98px) {
      .tombol-utama {
        width: min(100%, 320px);
        min-width: 0;
      }
    }

    section {
      scroll-margin-top: 85px !important;
    }

    .card-lab {
      width: 100%;
      max-width: 380px;
      margin-inline: auto !important;
    }

    .foto-lab {
      height: 190px;
      object-fit: cover;
    }

    .denah-map {
      background: #f8f9fa;
      border: 1px solid #dee2e6;
      border-radius: 12px;
      padding: 8px;
      overflow-x: auto;
    }

    .denah-map svg {
      width: 100%;
      min-width: 560px;
      height: auto;
      display: block;
    }

    .denah-room {
      cursor: pointer;
    }

    .denah-room rect {
      fill: #ffffff;
      stroke: #dee2e6;
      stroke-width: 2;
    }

    .denah-room text {
      fill: #212529;
      font-size: 13px;
      font-weight: 700;
      text-anchor: middle;
    }

    .denah-lab rect {
      fill: #D31F28;
      stroke: #a8121a;
    }

    .denah-lab text {
      fill: #ffffff;
    }

    .denah-server rect {
      fill: #111827;
      stroke: #111827;
    }

    .denah-server text {
      fill: #ffffff;
    }

    .denah-room.terpilih rect {
      stroke: #111111;
      stroke-width: 4;
    }

    .denah-small {
      font-size: 11px;
      font-weight: 700;
      fill: #6c757d;
      text-anchor: middle;
    }

    @media (max-width: 575.98px) {
      .card-lab {
        max-width: 350px;
      }

      .foto-lab {
        height: 145px;
      }

      .card-lab .card-body {
        padding: 1rem;
      }

      .card-lab .card-title {
        font-size: 1.05rem;
      }
    }
  </style>
  <title>Laboratorium Komputer</title>
</head>

<body data-bs-spy="scroll" data-bs-target="#navbarmenu" data-bs-root-margin="-80px 0px -40%" tabindex="0">
  <!-- header Navbar -->
  <nav class="navbar navbar-expand-lg bg-white fixed-top shadow-sm py-3 px-2 px-lg-3" style="min-height:76px;">
    <div class="container-fluid">
      <a class="navbar-brand" href="#lab">
        <img src="{{asset('img/jtifmerah.png')}}" alt="Logo UNG" class="logo-lab">
      </a>
      <button class="navbar-toggler red-bg" style="border-color: white !important;" type="button"
        data-bs-toggle="offcanvas" data-bs-target="#navbarmenu" aria-controls="navbarmenu" aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="offcanvas offcanvas-start" tabindex="-1" id="navbarmenu" aria-labelledby="navbarmenuLabel">
        <div class="offcanvas-header d-lg-none">
          <h5 class="offcanvas-title fw-bold" id="navbarmenuLabel">Menu</h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
        </div>
        <div class="offcanvas-body">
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
            <li class="nav-item">
              <a class="nav-link pink-hover" href="#" data-bs-toggle="modal" data-bs-target="#modalDenah">Denah Lab</a>
            </li>
            <li class="nav-item d-flex align-items-center">
              @if (!session('active_role'))
                <a class="btn red-bg px-3 py-1" href="{{route('login')}}">Login</a>
              @elseif (session('active_role') === 'Mahasiswa')
                <a class="btn red-bg px-3 py-1" href="{{route('mahasiswa.beranda')}}">Masuk</a>
              @elseif (session('active_role') === 'Asisten Lab')
                <a class="btn red-bg px-3 py-1" href="{{route('aslab.pengajuan')}}">Masuk</a>
              @elseif (session('active_role') === 'Admin')
                <a class="btn red-bg px-3 py-1" href="{{route('admin.akun')}}">Masuk</a>
              @endif
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <!-- main content -->
  <!-- content 1-->
  <section id="lab" class="py-5 bg-body">
    <div class="container px-3 px-md-4">
      <div class="app-content-header">
        <div class="mb-4 px-0">
          <h1 class="mb-0 flex text-center">
            Kesediaan Lab
          </h1>
          <div class="d-flex flex-column flex-sm-row align-items-center gap-2 py-4 justify-content-center">
            <a class="btn red-bg px-3 py-2 rounded-4 tombol-utama" href="{{route('login')}}">
              Ajukan Peminjaman
            </a>
            <a class="btn red-border hoverbtn px-3 py-2 rounded-4 tombol-utama" href="#alur">
              Alur Peminjaman
            </a>
          </div>
        </div>
      </div>
      <!-- card per lab -->
      <div class="row g-3 g-lg-4 justify-content-center mx-0">
        @forelse ($lab as $i)
          @php
            $peminjaman = null;
            $jamSekarang = now()->format('H:i');
            foreach ($i->peminjamans as $p) {
              if (
                $p->status == 'disetujui' &&
                substr($p->jam_mulai, 0, 5) <= $jamSekarang &&
                substr($p->jam_selesai, 0, 5) > $jamSekarang
              ) {
                $peminjaman = $p;
                break;
              }
            }
            $fotoLab = $i->foto_lab ?? $i->foto ?? null;
          @endphp
          <div class="col-12 col-sm-8 col-md-6 col-lg-4 d-flex justify-content-center mx-auto px-0 px-md-2">
            <div class="card shadow h-100 w-100 mx-auto rounded-4 overflow-hidden card-lab">
              <!-- foto lab -->
              <div class="position-relative">
                <img src="{{ $fotoLab ? asset('storage/' . $fotoLab) : asset('img/gambarlab.jpeg') }}"
                  onerror="this.onerror=null;this.src='{{ asset('img/gambarlab.jpeg') }}';" alt="Foto {{ $i?->nama_lab }}"
                  class="card-img-top foto-lab">
                <!-- status kotak panjang -->
                @if ($i->status->value === 'maintenance')
                  <div class="position-absolute bottom-0 start-0 end-0 bg-warning text-dark fw-bold text-center py-2">
                    Maintenance
                  </div>
                @elseif (($statusLabHomepage[$i->id]['status'] ?? null) === 'dipinjam')
                  <div class="position-absolute bottom-0 start-0 end-0 bg-primary text-white fw-bold text-center py-2">
                    Dipinjam
                    <small class="fw-normal">({{ $statusLabHomepage[$i->id]['tipe'] }})</small>
                  </div>
                @elseif (($statusLabHomepage[$i->id]['status'] ?? null) === 'terjadwal')
                  <div class="position-absolute bottom-0 start-0 end-0 bg-info text-dark fw-bold text-center py-2">
                    Terjadwal
                    <small class="fw-normal">({{ $statusLabHomepage[$i->id]['tipe'] }})</small>
                  </div>
                @else
                  <div class="position-absolute bottom-0 start-0 end-0 bg-success text-white fw-bold text-center py-2">
                    Tersedia
                  </div>
                @endif
              </div>
              <div class="card-body d-flex flex-column">
                <!-- nama lab -->
                <h5 class="card-title fw-bold mb-1">{{$i?->nama_lab}}</h5>
                <!-- lokasi dan kapasitas -->
                <p class="text-secondary mb-3">
                  <i class="bi bi-geo-alt me-1"></i>{{$i?->lokasi}}
                  @if (!empty($i->kapasitas))
                    · {{$i->kapasitas}} kursi
                  @endif
                </p>
                <!-- kelas -->
                <div class="d-flex justify-content-between border-top py-2">
                  <span class="text-secondary">Kelas</span>
                  <span class="fw-semibold text-end">
                    @if ($i->status->value === 'maintenance')
                      -
                    @elseif ($peminjaman?->status === 'disetujui')
                      {{$peminjaman?->user?->kelas_jurusan}}
                    @elseif (!empty($statusLabHomepage[$i->id]))
                      {{$statusLabHomepage[$i->id]['kelas']}}
                    @else
                      -
                    @endif
                  </span>
                </div>
                <!-- mata kuliah -->
                <div class="d-flex justify-content-between border-top py-2">
                  <span class="text-secondary">Mata Kuliah</span>
                  <span class="fw-semibold text-end">
                    @if ($i->status->value === 'maintenance')
                      -
                    @elseif ($peminjaman?->status === 'disetujui')
                      {{$peminjaman?->mata_kuliah}}
                    @elseif (!empty($statusLabHomepage[$i->id]))
                      {{$statusLabHomepage[$i->id]['mata_kuliah'] ?? '-'}}
                    @else
                      -
                    @endif
                  </span>
                </div>
                <!-- waktu -->
                <div class="d-flex justify-content-between border-top border-bottom py-2 mb-3">
                  <span class="text-secondary">Waktu</span>
                  <span class="fw-semibold text-end">
                    @if ($i->status->value === 'maintenance')
                      -
                    @elseif ($peminjaman?->status === 'disetujui')
                      {{substr($peminjaman?->jam_mulai, 0, 5)}} - {{substr($peminjaman?->jam_selesai, 0, 5)}}
                    @elseif (!empty($statusLabHomepage[$i->id]))
                      {{str_replace('-', ' - ', $statusLabHomepage[$i->id]['jam'])}}
                    @elseif($peminjaman?->status === 'pending')
                      {{substr($peminjaman?->jam_mulai, 0, 5)}} - {{substr($peminjaman?->jam_selesai, 0, 5)}}
                    @else
                      -
                    @endif
                  </span>
                </div>
                <!-- aksi -->
                <button type="button" class="btn btn-outline-danger w-100 rounded-3 mt-auto" data-bs-toggle="modal"
                  data-bs-target="#modalJadwal{{ $i->id }}" title="Lihat Jadwal Terbooking">
                  <i class="bi bi-eye me-1"></i> Lihat Jadwal
                </button>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="card shadow rounded-4">
              <div class="card-body text-center text-muted py-4">
                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                Belum ada Laboratorium yang di Inputkan.
              </div>
            </div>
          </div>
        @endforelse
      </div>
      <!-- modalnya nih -->
      @foreach ($lab as $i)
        @php
          $jadwalHariIni = $i->peminjamans->sortBy('jam_mulai');
        @endphp
        <div class="modal fade" id="modalJadwal{{ $i->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow">
              <div class="modal-header red-bg">
                <h5 class="modal-title fw-bold">
                  <i class="bi bi-clock-history me-2"></i>Jadwal Terbooking — {{ $i?->nama_lab }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                  aria-label="Close"></button>
              </div>

              <div class="modal-body p-4">
                @if ($jadwalHariIni->isEmpty())
                  <div class="text-center py-4 text-secondary">
                    <b>Belum ada jadwal yang dibooking hari ini.</b>
                    <p class="small mb-0">Ruangan lab ini tersedia sepanjang hari.</p>
                  </div>
                @else
                  <p class="small text-secondary mb-3">
                    Berikut adalah daftar jam yang sudah dipesan (status <b>Disetujui</b> maupun <b>Dalam Pengajuan</b>)
                    agar tidak terjadi bentrok jadwal:
                  </p>
                  <div class="border rounded-2 overflow-auto">
                    <table class="table table-bordered text-center align-middle mb-0">
                      <thead>
                        <tr>
                          <!-- kolom 1 -->
                          <th>Waktu</th>
                          <!-- kolom 2 -->
                          <th>Kelas</th>
                          <!-- kolom 3 -->
                          <th>Mata Kuliah</th>
                          <!-- kolom 4 -->
                          <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($jadwalHariIni as $jadwal)
                          <tr>
                            <!-- kolom waktu -->
                            <td class="fw-bold">
                              {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}
                            </td>
                            <!-- kolom kelas -->
                            <td>{{ $jadwal->user?->kelas_jurusan ?? '-' }}</td>
                            <!-- kolom mata kuliah -->
                            <td>{{ $jadwal->mata_kuliah ?? '-' }}</td>
                            <!-- kolom status -->
                            <td>
                              @if ($jadwal->status === 'disetujui')
                                <span class="badge bg-primary px-3 py-2">Terjadwal</span>
                              @else
                                <span class="badge bg-info text-dark px-3 py-2">Dalam Pengajuan</span>
                              @endif
                            </td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                @endif
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Tutup</button>
                <a href="{{ route('login') }}" class="btn red-bg rounded-3">Ajukan Peminjaman</a>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </section>

  <!-- content 2 -->
  <section id="alur" class="pb-4 my-5 bg-body">
    <div class="container pt-5">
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
                  Taruh KTM fisik di meja depan <b>Ruang Server (Lantai 3)</b>, ambil kuncinya, lalu kirim foto bukti di
                  sistem.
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
                  Gunakan lab hingga mata kuliah atau kegiatanmu selesai. Tetap jaga kebersihan dan kerapian perangkat
                  ya!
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
                  Kembalikan kunci ke tempat semula, ambil KTM-mu, lalu kirim foto bukti pengembalian dan catatan
                  kondisi lab. Beres!
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- content 3 -->
  <section id="profil" class="py-5 my-5 bg-body">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-lg-6">
          <div class="text-center text-lg-start">
            <h1 class="red-tx">Peminjaman Lab Komputer</h1>
            <h1>Tanpa antre di Ruangan Server</h1>
            <p>Sistem Informasi Peminjaman Lab Komputer, Kampus 4 Universitas Negeri Gorontalo.</p>
            <div class="row g-2 mt-4 text-start">
              <div class="col-sm-6">
                <a href="https://maps.app.goo.gl/FbtDmL2L1TDLGeRw6" target="_blank" rel="noopener"
                  class="border rounded-3 p-3 h-100 pink-hover d-block text-decoration-none text-dark">
                  <i class="bi bi-geo-alt red-tx me-2"></i>
                  <b>Kampus 4 UNG</b>
                  <p class="mb-0 small text-secondary">Laboratorium Komputer Universitas Negeri Gorontalo.</p>
                </a>
              </div>
              <div class="col-sm-6">
                <div class="border rounded-3 p-3 h-100 pink-hover">
                  <i class="bi bi-globe red-tx me-2"></i>
                  <b>Peminjaman Online</b>
                  <p class="mb-0 small text-secondary">Ajukan peminjaman lab secara online, tanpa antre.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <!-- Card pak azhar -->
          <div class="card rounded-4 shadow d-flex justify-content-center card-pak-azhar">
            <div class="card-body row">
              <div class="col-12 col-lg-5 border-end">
                <div class="text-center mb-3 mb-lg-3" style="color:gray!important; font-weight:900 !important;">
                  KEPALA LABORATORIUM
                </div>
                <div class="d-flex justify-content-center">
                  <img src="{{asset('img/kalab-ti.png')}}" alt="Kepala Lab"
                    class="rounded-circle border border-3 border-gray p-1"
                    style="width: 120px !important; height: 120px !important; object-fit:cover">
                </div>
                <div class="text-center mt-2" style="font-weight:900 !important;">
                  Ahmad Azhar Kadim, S.Kom., M.Kom
                </div>
              </div>
              <div class="col-12 col-lg-7">
                <div class="mb-2">
                  <span class="head-tag">
                    NIP / NIDN
                  </span><br>
                  <span class="body-tag">
                    199409052020121012 / 0005099402
                  </span>
                </div>
                <div class="mb-2">
                  <span class="head-tag">
                    Email Akademik
                  </span class="body-tag"><br>
                  <a href="mailto:azharkadim@ung.ac.id"
                    style="color: #0A3BB8 !important; text-decoration: none !important;">
                    azharkadim@ung.ac.id
                  </a>
                </div>
                <div class="mb-2">
                  <span class="head-tag">
                    Riwayat Pendidikan
                  </span><br>
                  <span class="body-tag">
                    S1 Komputer, S2 Komputer/Teknologi Informasi
                  </span>
                </div>
                <div class="mb-2">
                  <span class="head-tag">
                    Bidang Minat / Keahlian
                  </span><br>
                  <span class="body-tag">
                    Internet of Things, Rekayasa Perangkat Lunak, Jaringan Komputer </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div><br>
  </section>
  <!-- footer -->
  <footer class="bg-white mb-0">
    <div class="container mb-5">
      <!-- baris 1 -->
      <div class="row align-items-center border-top py-4 mb-5">
        <div class="col-12 col-lg-6">
          <a href="#lab">
            <img src="{{asset('img/jtifmerah.png')}}" alt="Logo UNG" class="logo-lab">
          </a>
        </div>
        <div class="col-12 col-lg-6">
          <div class="d-flex fw-semibold">
            <a class="nav-link pink-hover px-3 py-1 ms-auto" href="#lab">Lab</a>
            <a class="nav-link pink-hover px-3 py-1" href="#alur">Alur</a>
            <a class="nav-link pink-hover px-3 py-1" href="#profil">Profil</a>
          </div>
        </div>
      </div>

      <!-- baris 2 -->
      <div class="row align-items-center border-top py-3">
        <div class="col-12 col-lg-5">
          <p class="mb-0 fw-semibold">
            Universitas Negeri Gorontalo, "Unggul dan Berdaya Saing"
          </p>
        </div>
        <div class="col-12 col-lg-7">
          <div class="d-flex fw-semibold">
            <a class="nav-link pink-hover px-3 py-1 ms-auto" href="tel:(0435) 821012">
              <i class="bi bi-telephone me-2"></i>(0435) 821012
            </a>
            <a class="nav-link pink-hover px-3 py-1" href="mailto:ti@ung.ac.id">
              <i class="bi bi-envelope me-2"></i>informatika@ung.ac.id
            </a>
            <a class="nav-link pink-hover px-3 py-1" href="https://ung.ac.id">
              <i class="bi bi-globe me-2"></i>ung.ac.id
            </a>
          </div>
        </div>
      </div>

      <!-- copyright -->
      <p class="text-center text-secondary small mb-0 py-4">
        © 2026 Teknik Informatika, UNG. All rights reserved.
      </p>
    </div>
  </footer>
  <!-- modal denah lab -->
  <div class="modal fade" id="modalDenah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-sm-down">
      <div class="modal-content rounded-4 border-0 shadow">
        <div class="modal-header red-bg">
          <h5 class="modal-title fw-bold"><i class="bi bi-map me-2"></i>Denah Lab</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-3 p-md-4">
          <div class="d-flex gap-2 mb-3">
            <button type="button" id="btnLantai2" class="btn red-bg flex-fill fw-bold" onclick="tampilDenah(2)">Lantai
              2</button>
            <button type="button" id="btnLantai3" class="btn btn-outline-danger flex-fill fw-bold"
              onclick="tampilDenah(3)">Lantai 3</button>
          </div>

          <!-- denah lantai 2 -->
          <div id="denahLantai2" class="denah-map">
            <svg viewBox="0 0 700 390" role="img" aria-label="Denah lab lantai 2">
              <rect x="15" y="70" width="125" height="285" rx="16" fill="none" stroke="#dee2e6" stroke-width="3" />
              <g stroke="#664d03" stroke-width="5" fill="none">
                <path d="M22 315 h16 v-18 h16 v-18 h16 v-18 h16" />
              </g>
              <text x="54" y="340" text-anchor="middle" font-size="12" font-weight="800" fill="#664d03">Tangga
                naik</text>
              <g class="denah-room" data-nama="Mading"
                data-info="Pertama terlihat setelah naik tangga, sebelum belok kanan.">
                <rect x="42" y="92" width="86" height="48" rx="8" /><text x="85" y="121">Mading</text>
              </g>
              <g class="denah-room" data-nama="Kamar Mandi" data-info="Di sebelah tangga pertama lantai 2.">
                <rect x="94" y="252" width="38" height="68" rx="8" /><text x="113" y="282"
                  font-size="11">Kamar</text><text x="113" y="300" font-size="11">Mandi</text>
              </g>
              <circle cx="94" cy="195" r="23" fill="none" stroke="#D31F28" stroke-width="3" stroke-dasharray="5 5" />
              <polygon points="81,179 81,211 114,195" fill="#ffffff" stroke="#111111" stroke-width="5"
                stroke-linejoin="round" />
              <text class="denah-small" x="94" y="234">kamu di sini</text>
              <text class="denah-small" x="94" y="158">belok kanan</text>
              <rect x="135" y="170" width="11" height="42" fill="#111111" /><text class="denah-small" x="140"
                y="230">Pintu</text>
              <rect x="146" y="172" width="52" height="38" fill="#d7dde5" stroke="#dee2e6" />
              <path d="M150 191 H194" stroke="#ffffff" stroke-width="4" stroke-dasharray="10 7" />
              <text class="denah-small" x="172" y="162">penghubung</text>
              <rect x="198" y="170" width="11" height="40" fill="#111111" /><text class="denah-small" x="203"
                y="230">Pintu</text>
              <rect x="209" y="25" width="476" height="340" rx="16" fill="none" stroke="#dee2e6" stroke-width="3" />
              <g class="denah-room denah-lab" data-nama="Lab Praktik Mandiri"
                data-info="Lab pertama di sebelah kiri lorong lantai 2.">
                <rect x="225" y="45" width="124" height="105" rx="10" /><text x="287" y="92">Lab Praktik</text><text
                  x="287" y="114">Mandiri</text>
              </g>
              <g class="denah-room denah-lab" data-nama="Lab Basis Data"
                data-info="Lab kedua di sebelah kiri lorong lantai 2.">
                <rect x="352" y="45" width="124" height="105" rx="10" /><text x="414" y="92">Lab Basis</text><text
                  x="414" y="114">Data</text>
              </g>
              <g class="denah-room denah-lab" data-nama="Lab Pemrograman Dasar"
                data-info="Lab ketiga di sebelah kiri lorong lantai 2.">
                <rect x="479" y="45" width="124" height="105" rx="10" /><text x="541" y="92">Lab Pemrograman</text><text
                  x="541" y="114">Dasar</text>
              </g>
              <rect x="225" y="168" width="449" height="46" rx="8" fill="none" stroke="#6c757d" stroke-dasharray="7 7"
                stroke-width="2" />
              <text x="450" y="196" text-anchor="middle" fill="#6c757d" font-size="12" font-weight="800">LORONG</text>
              <g class="denah-room" data-nama="Ruang Riset Pend. Tek. Informasi"
                data-info="RRPTI, di seberang Lab Praktik Mandiri.">
                <rect x="225" y="235" width="100" height="95" rx="10" /><text x="275" y="287">RRPTI</text>
              </g>
              <g class="denah-room" data-nama="Ruang Riset Sistem Informasi"
                data-info="RRSI, di seberang Lab Basis Data.">
                <rect x="328" y="235" width="100" height="95" rx="10" /><text x="378" y="287">RRSI</text>
              </g>
              <g class="denah-room" data-nama="Ruang Sidang Teknik Informatika"
                data-info="RSTI, di seberang Lab Pemrograman Dasar.">
                <rect x="431" y="235" width="80" height="95" rx="10" /><text x="471" y="287">RSTI</text>
              </g>
              <g class="denah-room" data-nama="Mushola"
                data-info="Di ujung lorong lantai 2, di samping tangga ke lantai 3.">
                <rect x="514" y="235" width="30" height="95" rx="10" /><text x="529" y="282" font-size="11"
                  transform="rotate(-90 529 282)">Mushola</text>
              </g>
              <g class="denah-room" data-nama="Mushola"
                data-info="Di ujung lorong lantai 2, di samping tangga ke lantai 3.">
                <rect x="547" y="235" width="30" height="95" rx="10" /><text x="562" y="282" font-size="11"
                  transform="rotate(-90 562 282)">Mushola</text>
              </g>
              <g stroke="#664d03" stroke-width="5" fill="none">
                <path d="M585 315 h20 v-20 h20 v-20 h20 v-20 h20" />
              </g>
              <text x="625" y="345" text-anchor="middle" font-size="12" font-weight="800" fill="#664d03">ke Lantai
                3</text>
            </svg>
          </div>

          <!-- denah lantai 3 -->
          <div id="denahLantai3" class="denah-map d-none">
            <svg viewBox="0 0 700 390" role="img" aria-label="Denah lab lantai 3">
              <rect x="15" y="70" width="125" height="285" rx="16" fill="none" stroke="#dee2e6" stroke-width="3" />
              <g stroke="#664d03" stroke-width="5" fill="none">
                <path d="M28 310 h21 v-21 h21 v-21 h21 v-21 h21" />
              </g>
              <text x="77" y="340" text-anchor="middle" font-size="12" font-weight="800" fill="#664d03">Tangga dari
                Lantai 2</text>
              <circle cx="94" cy="195" r="23" fill="none" stroke="#D31F28" stroke-width="3" stroke-dasharray="5 5" />
              <polygon points="81,179 81,211 114,195" fill="#ffffff" stroke="#111111" stroke-width="5"
                stroke-linejoin="round" />
              <text class="denah-small" x="94" y="234">kamu di sini</text>
              <text class="denah-small" x="94" y="158">belok kanan</text>
              <rect x="135" y="170" width="11" height="42" fill="#111111" /><text class="denah-small" x="140"
                y="230">Pintu</text>
              <rect x="146" y="172" width="52" height="38" fill="#d7dde5" stroke="#dee2e6" />
              <path d="M150 191 H194" stroke="#ffffff" stroke-width="4" stroke-dasharray="10 7" />
              <text class="denah-small" x="172" y="162">penghubung</text>
              <rect x="198" y="170" width="11" height="40" fill="#111111" /><text class="denah-small" x="203"
                y="230">Pintu</text>
              <rect x="209" y="25" width="476" height="340" rx="16" fill="none" stroke="#dee2e6" stroke-width="3" />
              <g class="denah-room denah-lab" data-nama="Lab Jaringan"
                data-info="Berseberangan dengan Lab Pemrograman Lanjutan.">
                <rect x="285" y="45" width="124" height="105" rx="10" /><text x="347" y="102">Lab Jaringan</text>
              </g>
              <g class="denah-room denah-lab" data-nama="Lab Multimedia"
                data-info="Berseberangan dengan Studio Informatika.">
                <rect x="412" y="45" width="124" height="105" rx="10" /><text x="474" y="102">Lab Multimedia</text>
              </g>
              <g class="denah-room denah-server" data-nama="Ruang Server"
                data-info="Di sebelah Lab Multimedia, berseberangan dengan tangga.">
                <rect x="539" y="45" width="135" height="105" rx="10" /><text x="606" y="102">Ruang Server</text>
              </g>
              <rect x="225" y="168" width="449" height="46" rx="8" fill="none" stroke="#6c757d" stroke-dasharray="7 7"
                stroke-width="2" />
              <text x="450" y="196" text-anchor="middle" fill="#6c757d" font-size="12" font-weight="800">LORONG</text>
              <g class="denah-room" data-nama="Kamar Mandi"
                data-info="Ditemui lebih dulu sebelum Lab Pemrograman Lanjutan.">
                <rect x="225" y="235" width="57" height="95" rx="10" /><text x="253" y="275">Kamar</text><text x="253"
                  y="297">Mandi</text>
              </g>
              <g class="denah-room denah-lab" data-nama="Lab Pemrograman Lanjutan"
                data-info="Berseberangan dengan Lab Jaringan.">
                <rect x="285" y="235" width="124" height="95" rx="10" /><text x="347" y="275">Lab
                  Pemrograman</text><text x="347" y="297">Lanjutan</text>
              </g>
              <g class="denah-room" data-nama="Studio Informatika" data-info="Di seberang Lab Multimedia.">
                <rect x="412" y="235" width="124" height="95" rx="10" /><text x="474" y="275">Studio</text><text x="474"
                  y="297">Informatika</text>
              </g>
              <g stroke="#664d03" stroke-width="5" fill="none">
                <path d="M552 315 h22 v-20 h22 v-20 h22 v-20 h22" />
              </g>
              <text x="606" y="345" text-anchor="middle" font-size="12" font-weight="800" fill="#664d03">Tangga</text>
            </svg>
          </div>

          <div class="border rounded-3 p-3 mt-3">
            <b id="infoDenahNama">Lab Praktik Mandiri · Lantai 2</b>
            <div id="infoDenahIsi" class="text-secondary small">Lab pertama di sebelah kiri lorong lantai 2.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.querySelectorAll('#navbarmenu .nav-link').forEach(function (link) {
      link.addEventListener('click', function () {
        var menu = bootstrap.Offcanvas.getInstance(document.getElementById('navbarmenu'));
        if (menu) menu.hide();
      });
    });
  </script>
  <script>
    function tampilDenah(lantai) {
      document.getElementById('denahLantai2').classList.toggle('d-none', lantai !== 2);
      document.getElementById('denahLantai3').classList.toggle('d-none', lantai !== 3);
      document.getElementById('btnLantai2').className = lantai === 2
        ? 'btn red-bg flex-fill fw-bold'
        : 'btn btn-outline-danger flex-fill fw-bold';
      document.getElementById('btnLantai3').className = lantai === 3
        ? 'btn red-bg flex-fill fw-bold'
        : 'btn btn-outline-danger flex-fill fw-bold';

      document.querySelectorAll('.denah-room').forEach(function (r) {
        r.classList.remove('terpilih');
      });

      if (lantai === 3) {
        document.getElementById('infoDenahNama').textContent = 'Lab Jaringan · Lantai 3';
        document.getElementById('infoDenahIsi').textContent = 'Berseberangan dengan Lab Pemrograman Lanjutan.';
      } else {
        document.getElementById('infoDenahNama').textContent = 'Lab Praktik Mandiri · Lantai 2';
        document.getElementById('infoDenahIsi').textContent = 'Lab pertama di sebelah kiri lorong lantai 2.';
      }
    }

    document.querySelectorAll('.denah-room').forEach(function (ruangan) {
      ruangan.addEventListener('click', function () {
        document.querySelectorAll('.denah-room').forEach(function (r) {
          r.classList.remove('terpilih');
        });
        ruangan.classList.add('terpilih');
        const lantai = ruangan.closest('#denahLantai3') ? 3 : 2;
        document.getElementById('infoDenahNama').textContent =
          ruangan.dataset.nama + ' · Lantai ' + lantai;
        document.getElementById('infoDenahIsi').textContent = ruangan.dataset.info;
      });
    });
  </script>
</body>

</html>