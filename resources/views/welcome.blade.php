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

      .navbar-collapse {
        grid-column: 1 / -1;
        grid-row: 2;
        width: 100%;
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
      width: 80%;
      margin-right: 60px;
    }

    @media (max-width: 991.98px) {
      .card-pak-azhar {
        width: 80 %;
        margin-right: 0;
      }
    }

    section {
      scroll-margin-top: 85px !important;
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
        data-bs-toggle="collapse" data-bs-target="#navbarmenu" aria-controls="navbarmenu" aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarmenu">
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
  </nav>

  <!-- main content -->
  <!-- content 1-->
  <section id="lab" class="py-5 bg-body">
    <div class="container">
      <div class="app-content-header">
        <div class="container mb-4">
          <h1 class="mb-0 flex text-center">
            Kesediaan Lab
          </h1>
          <div class="d-flex flex-sm-row gap-2 py-4 justify-content-center">
            <a class="btn red-bg px-3 py-2 rounded-4" style="min-width: 200px;" href="{{route('login')}}">
              Ajukan Peminjaman
            </a>
            <a class="btn red-border hoverbtn px-3 py-2 rounded-4" style="min-width: 200px;" href="#alur">
              Alur Peminjaman
            </a>
          </div>
        </div>
      </div>
      <div class="card shadow">
        <div class="card-body">
          <div class="border rounded-2 overflow-auto">
            <table border="0" class="table table-bordered text-center align-middle mb-0">
              <thead>
                <tr>
                  <!-- kolom 1 -->
                  <th>Lab</th>
                  <!-- kolom 2 -->
                  <th>Status</th>
                  <!-- kolom 3 -->
                  <th>Kelas</th>
                  <!-- kolom 4 -->
                  <th>Mata Kuliah</th>
                  <!-- kolom 5 -->
                  <th>Waktu</th>
                  <!-- kolom 6 -->
                  <th>Lokasi</th>
                  <!-- kolom 7 -->
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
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
                  @endphp
                  <tr>
                    <!-- kolom 1 -->
                    <td>{{$i?->nama_lab}}</td>
                    <!-- kolom 2 -->
                    <td>
                      @if ($i->status->value === 'maintenance')
                        <div class="btn btn-warning">
                          Maintenance
                        </div>
                      @elseif (($statusLabHomepage[$i->id]['status'] ?? null) === 'dipinjam')
                        <div class="btn btn-primary">
                          Dipinjam
                        </div>
                        <small class="d-block text-secondary mt-1">
                          {{ $statusLabHomepage[$i->id]['tipe'] }}
                        </small>
                      @elseif (($statusLabHomepage[$i->id]['status'] ?? null) === 'terjadwal')
                        <div class="btn btn-info">
                          Terjadwal
                        </div>
                        <small class="d-block text-secondary mt-1">
                          {{ $statusLabHomepage[$i->id]['tipe'] }}
                        </small>
                      @else
                        <div class="btn btn-success">
                          Tersedia
                        </div>
                      @endif
                      <!-- @if ($i->status->value === 'maintenance')
                                    <div class="btn btn-warning">
                                      Maintenance
                                    </div>
                                  @elseif ($peminjaman?->status === 'disetujui')
                                    <div class="btn btn-primary">
                                      Terjadwal
                                    </div>
                                  @elseif($peminjaman?->status === 'pending')
                                    <div class="btn btn-primary">
                                      Terjadwal
                                    </div>
                                  @else
                                    <div class="btn btn-success">
                                      Tersedia
                                    </div>
                                  @endif -->
                    </td>
                    <!-- kolom 3 -->
                    <td>
                      @if ($i->status->value === 'maintenance')
                        <p>-</p>
                      @elseif ($peminjaman?->status === 'disetujui')
                        {{$peminjaman?->user?->kelas_jurusan}}
                      @elseif (!empty($statusLabHomepage[$i->id]))
                        {{$statusLabHomepage[$i->id]['kelas']}}
                      @else
                        <p>-</p>
                      @endif
                    </td>
                    <!-- kolom 4 -->
                    <td>
                      @if ($i->status->value === 'maintenance')
                        <p>-</p>
                      @elseif ($peminjaman?->status === 'disetujui')
                        {{$peminjaman?->mata_kuliah}}
                      @elseif (!empty($statusLabHomepage[$i->id]))
                        {{$statusLabHomepage[$i->id]['mata_kuliah'] ?? '-'}}
                      @else
                        <p>-</p>
                      @endif
                    </td>
                    <!-- kolom 5 -->
                    <td>
                      @if ($i->status->value === 'maintenance')
                        <p>-</p>
                      @elseif ($peminjaman?->status === 'disetujui')
                        {{substr($peminjaman?->jam_mulai, 0, 5)}} - {{substr($peminjaman?->jam_selesai, 0, 5)}}
                      @elseif (!empty($statusLabHomepage[$i->id]))
                        {{str_replace('-', ' - ', $statusLabHomepage[$i->id]['jam'])}}
                      @elseif($peminjaman?->status === 'pending')
                        {{substr($peminjaman?->jam_mulai, 0, 5)}} - {{substr($peminjaman?->jam_selesai, 0, 5)}}
                      @else
                        <p>-</p>
                      @endif
                    </td>
                    <!-- kolom 6 -->
                    <td>{{$i?->lokasi}}</td>
                    <!-- kolom 7 -->
                    <td>
                      <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                        data-bs-target="#modalJadwal{{ $i->id }}" title="Lihat Jadwal Terbooking"> <i
                          class="bi bi-eye"></i>
                      </button>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                      <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                      Belum ada Laboratorium yang di Inputkan.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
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
  <section id="profil" class="py-2 my-5 bg-body">
    <div class="container">
      <div class="row g-0 align-items-center">
        <div class="col-lg-7">
          <div class="">
            <h1 class="red-tx">Peminjaman Lab Komputer</h1>
            <h1>Tanpa antre di Ruangan Server</h1>
            <p>Sistem Informasi Peminjaman Lab Komputer, Kampus 4 Universitas Negeri Gorontalo.</p>
          </div>
          <div class="d-flex justify-content-center">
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
        <div class="col-lg-5">
          <!-- Gambar Lab-->
          <img src="{{asset('img/gambarlab.jpeg')}}" alt="Laboratorium Komputer" class="img-fluid rounded-3"
            style="height: 430px !important; width: 449px!important;">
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
            <a class="nav-link pink-hover px-3 py-1 ms-auto" href="tel:+628114333963">
              <i class="bi bi-telephone me-2"></i>+(62) 85242971471
            </a>
            <a class="nav-link pink-hover px-3 py-1" href="mailto:rrianafriansyah@gmail.com">
              <i class="bi bi-envelope me-2"></i>rrianafriansyah@gmail.com
            </a>
            <a class="nav-link pink-hover px-3 py-1" href="https://ung.ac.id">
              <i class="bi bi-globe me-2"></i>ung.ac.id
            </a>
          </div>
        </div>
      </div>

      <!-- copyright -->
      <p class="text-center text-secondary small mb-0 py-4">
        © Kelompok 2 Angkatan 2024 UNG
      </p>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>