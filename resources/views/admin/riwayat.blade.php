@extends('layout.master')

@section('header')
    <h4 class="mb-0 fw-bold">Riwayat</h4>
@endsection

@section('title')

@endsection
@section('custom-content')
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 w-100">
                            <h5 class="mb-0 fw-bold">
                                <i class="bi bi-clock-history me-2 red-tx"></i>Riwayat Peminjaman Lab
                            </h5>

                            <ul class="nav nav-pills sm">
                                <li class="nav-item">
                                    <a class="nav-link {{ empty($status) ? 'active' : '' }} py-1 px-3"
                                        href="{{ route('admin.riwayat-peminjaman') }}">
                                        Semua ({{ $counts['semua'] }})
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link py-1 px-3 {{ $status === 'disetujui' ? 'active' : '' }}"
                                        href="{{ route('admin.riwayat-peminjaman', ['status' => 'disetujui']) }}">
                                        Disetujui ({{ $counts['disetujui'] }})
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link py-1 px-3 {{ $status === 'ditolak' ? 'active' : '' }}"
                                        href="{{ route('admin.riwayat-peminjaman', ['status' => 'ditolak']) }}">
                                        Ditolak ({{ $counts['ditolak'] }})
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link py-1 px-3 {{ $status === 'selesai' ? 'active' : '' }}"
                                        href="{{ route('admin.riwayat-peminjaman', ['status' => 'selesai']) }}">
                                        Selesai ({{ $counts['selesai'] }})
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link py-1 px-3 {{ $status === 'dibatalkan' ? 'active' : '' }}"
                                        href="{{ route('admin.riwayat-peminjaman', ['status' => 'dibatalkan']) }}">
                                        Dibatalkan ({{ $counts['dibatalkan'] }})
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="border rounded-0 overflow-auto">
                            <table class="table table-bordered table-hover text-center align-middle mb-0">
                                <thead class="table heading-table-red">
                                    <tr>
                                        <th>No</th>
                                        <th>Peminjam</th>
                                        <th>Lab</th>
                                        <th>Mata Kuliah</th>
                                        <th>Tanggal</th>
                                        <th>Jam</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($riwayats as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="text-start">
                                                <div class="fw-semibold">{{ $item->user->name ?? '-' }}</div>
                                                <small class="text-muted">{{ $item->user->nim_nip ?? '' }}</small>
                                            </td>
                                            <td>{{ $item->lab->nama_lab ?? '-' }}</td>
                                            <td>{{ $item->mata_kuliah ?? '-' }}</td>
                                            <td>{{ $item->tanggal_peminjaman->format('d M Y') }}</td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}
                                                -
                                                {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                                            </td>
                                            <td>
                                                @if ($item->status === 'disetujui')
                                                    <h5><span class="badge bg-success">Disetujui</span></h5>
                                                @elseif ($item->status === 'ditolak')
                                                    <h5><span class="badge bg-danger">Ditolak</span></h5>
                                                @elseif ($item->status === 'selesai')
                                                    <h5><span class="badge bg-primary">Selesai</span></h5>
                                                @elseif ($item->status === 'dibatalkan')
                                                    <h5><span class="badge bg-secondary">Dibatalkan</span></h5>
                                                @else
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-primary"
                                                    data-bs-toggle="modal" data-bs-target="#DetailModal"
                                                    data-nama="{{ $item->user->name ?? '-' }}"
                                                    data-nim="{{ $item->user->nim_nip ?? '-' }}"
                                                    data-kelas="{{ $item->user->kelas_jurusan ?? '-' }}"
                                                    data-lab="{{ $item->lab->nama_lab ?? '-' }}"
                                                    data-lab-alt="{{ $item->labAlternatif->nama_lab ?? '-' }}"
                                                    data-tipe="{{ $item->tipe_peminjaman === 'jadwal_tetap' ? 'Jadwal Tetap' : 'Non Jadwal' }}"
                                                    data-tanggal="{{ $item->tanggal_peminjaman->format('d M Y') }}"
                                                    data-jam="{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}"
                                                    data-mata-kuliah="{{ $item->mata_kuliah ?? '-' }}"
                                                    data-keperluan="{{ $item->keperluan }}"
                                                    data-status="{{ ucfirst($item->status) }}"
                                                    data-verifikator="{{ $item->verifikator->name ?? '-' }}"
                                                    data-verified-at="{{ $item->verified_at ? $item->verified_at->format('d M Y H:i') : '-' }}"
                                                    data-catatan="{{ $item->catatan_aslab ?? '-' }}" {{-- Data Log Kunci --}}
                                                    data-has-log-kunci="{{ $item->logKunci ? '1' : '0' }}"
                                                    data-status-kunci="{{ $item->logKunci ? ucwords(str_replace('_', ' ', $item->logKunci->status_kunci)) : '-' }}"
                                                    data-penitip="{{ $item->logKunci ? $item->logKunci->nama_penitip . ' (' . $item->logKunci->nomor_identitas_ktm . ')' : '-' }}"
                                                    data-waktu-ambil="{{ $item->logKunci?->waktu_diambil ? \Carbon\Carbon::parse($item->logKunci->waktu_diambil)->format('d M Y H:i') : '-' }}"
                                                    data-waktu-kembali="{{ $item->logKunci?->waktu_dikembalikan ? \Carbon\Carbon::parse($item->logKunci->waktu_dikembalikan)->format('d M Y H:i') : '-' }}"
                                                    data-kondisi="{{ $item->logKunci?->catatan_kondisi ?? '-' }}"
                                                    data-foto-ambil="{{$item->logKunci?->foto_ambil ? asset('storage/' . $item->logKunci->foto_ambil) : ''}}"
                                                    data-foto-kembali="{{$item->logKunci?->foto_kembali ? asset('storage/' . $item->logKunci->foto_kembali) : ''}}">

                                                    <i class="bi bi-eye"></i>
                                                </button>

                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">
                                                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                                Belum ada riwayat peminjaman lab.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Form detail data peminjaman -->
                        <div class="modal fade" id="DetailModal" tabindex="-1" data-bs-backdrop="static"
                            data-bs-keyboard="false" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">
                                            <i class="bi bi-info-circle me-2"></i>Detail Peminjaman Lab
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>


                                    <div class="modal-body">
                                        <table class="table table-sm table-borderless mb-0">

                                            <tbody>
                                                <tr>
                                                    <th style="width: 35%">Peminjam</th>
                                                    <td>: <span id="d_nama"></span> (<span id="d_nim"></span>)</td>
                                                </tr>

                                                <tr>
                                                    <th>Prodi / Kelas</th>
                                                    <td>: <span id="d_kelas"></span></td>
                                                </tr>

                                                <tr>
                                                    <th>Lab</th>
                                                    <td>: <span id="d_lab"></span></td>
                                                </tr>

                                                <tr>
                                                    <th>Lab Alternatif</th>
                                                    <td>: <span id="d_lab_alt"></span></td>
                                                </tr>

                                                <tr>
                                                    <th>Tipe Peminjaman</th>
                                                    <td>: <span id="d_tipe"></span></td>
                                                </tr>

                                                <tr>
                                                    <th>Tanggal & Jam</th>
                                                    <td>: <span id="d_tanggal"></span> | <span id="d_jam"></span></td>
                                                </tr>

                                                <tr>
                                                    <th>Mata Kuliah</th>
                                                    <td>: <span id="d_mata_kuliah"></span></td>
                                                </tr>

                                                <tr>
                                                    <th>Keperluan</th>
                                                    <td>: <span id="d_keperluan"></span></td>
                                                </tr>

                                                <tr>
                                                    <th>Status</th>
                                                    <td>: <span id="d_status" class="fw-bold"></span></td>
                                                </tr>

                                                <tr>
                                                    <th>Diverifikasi Oleh</th>
                                                    <td>: <span id="d_verifikator"></span> (<span
                                                            id="d_verified_at"></span>)</td>
                                                </tr>

                                                <tr>
                                                    <th>Catatan Aslab</th>
                                                    <td>: <span id="d_catatan"></span></td>
                                                </tr>
                                            </tbody>

                                            {{-- Bagian Log Kunci --}}
                                            <tbody id="section_log_kunci" class="d-none">

                                                <tr>
                                                    <td colspan="2">
                                                        <hr class="my-2">
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <th style="width: 35%">Status Kunci</th>
                                                    <td>: <span id="d_status_kunci" class="fw-semibold"></span></td>
                                                </tr>

                                                <tr>
                                                    <th>Penitip KTM</th>
                                                    <td>: <span id="d_penitip"></span></td>
                                                </tr>

                                                <tr>
                                                    <th>Waktu Ambil Kunci</th>
                                                    <td>: <span id="d_waktu_ambil"></span></td>
                                                </tr>

                                                <tr>
                                                    <th>Waktu Kembali Kunci</th>
                                                    <td>: <span id="d_waktu_kembali"></span></td>
                                                </tr>

                                                <tr>
                                                    <th>Catatan Kondisi</th>
                                                    <td>: <span id="d_kondisi"></span></td>
                                                </tr>

                                                <tr>
                                                    <th>Foto Bukti Kunci</th>
                                                    <td>
                                                        <div class="d-flex flex-wrap gap-3 mt-1">
                                                            <div>
                                                                <small
                                                                    class="text-secondary d-block mb-1">Pengambilan:</small>
                                                                <a id="d_link_foto_ambil" href="#" target="_blank"
                                                                    class="d-none">
                                                                    <img id="d_foto_ambil" src="" alt="Foto Pengambalian"
                                                                        class="img-thumbnail" style="max-height: 140px;">

                                                                </a>
                                                                <span id="d_no_foto_ambil" class="text-muted">-</span>
                                                            </div>
                                                            <div>
                                                                <small
                                                                    class="text-secondary d-block mb-1">Pengembalian:</small>
                                                                <a id="d_link_foto_kembali" href="#" target="_blank"
                                                                    class="d-none">
                                                                    <img id="d_foto_kembali" src="" alt="Foto Pengembalian"
                                                                        class="img-thumbnail" style="max-height: 140px;">
                                                                </a>
                                                                <span id="d_no_foto_kembali" class="text-muted">-</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>

                                            </tbody>

                                        </table>
                                    </div>


                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            document.getElementById('DetailModal')
                                .addEventListener('show.bs.modal', function (event) {

                                    // Mengambil tombol yang memicu modal
                                    const btn = event.relatedTarget;

                                    if (!btn) return;

                                    // =====================================
                                    // 1. MENGISI INFORMASI PEMINJAMAN
                                    // =====================================

                                    document.getElementById('d_nama').textContent = btn.dataset.nama;
                                    document.getElementById('d_nim').textContent = btn.dataset.nim;
                                    document.getElementById('d_kelas').textContent = btn.dataset.kelas;
                                    document.getElementById('d_lab').textContent = btn.dataset.lab;
                                    document.getElementById('d_lab_alt').textContent = btn.dataset.labAlt;
                                    document.getElementById('d_tipe').textContent = btn.dataset.tipe;
                                    document.getElementById('d_tanggal').textContent = btn.dataset.tanggal;
                                    document.getElementById('d_jam').textContent = btn.dataset.jam;
                                    document.getElementById('d_mata_kuliah').textContent = btn.dataset.mataKuliah;
                                    document.getElementById('d_keperluan').textContent = btn.dataset.keperluan;
                                    document.getElementById('d_status').textContent = btn.dataset.status;
                                    document.getElementById('d_verifikator').textContent = btn.dataset.verifikator;
                                    document.getElementById('d_verified_at').textContent = btn.dataset.verifiedAt;
                                    document.getElementById('d_catatan').textContent = btn.dataset.catatan;


                                    // =====================================
                                    // 2. MENGATUR TAMPILAN LOG KUNCI
                                    // =====================================

                                    const sectionLogKunci = document.getElementById('section_log_kunci');

                                    // Memeriksa status peminjaman dan ketersediaan log
                                    const status = btn.dataset.status.toLowerCase();
                                    const hasLogKunci = btn.dataset.hasLogKunci === '1';

                                    if (status === 'selesai' && hasLogKunci) {

                                        // Menampilkan bagian log kunci
                                        sectionLogKunci.classList.remove('d-none');

                                        // Mengisi informasi log kunci
                                        document.getElementById('d_status_kunci').textContent = btn.dataset.statusKunci;
                                        document.getElementById('d_penitip').textContent = btn.dataset.penitip;
                                        document.getElementById('d_waktu_ambil').textContent = btn.dataset.waktuAmbil;
                                        document.getElementById('d_waktu_kembali').textContent = btn.dataset.waktuKembali;
                                        document.getElementById('d_kondisi').textContent = btn.dataset.kondisi;

                                        const setFoto = (url, imgId, linkId, emptyId) => {
                                            const ada = Boolean(url);
                                            document.getElementById(linkId).classList.toggle('d-none', !ada);
                                            document.getElementById(emptyId).classList.toggle('d-none', ada);
                                            if (ada) {
                                                document.getElementById(imgId).src = url;
                                                document.getElementById(linkId).href = url;
                                            }
                                        };

                                        setFoto(btn.dataset.fotoAmbil, 'd_foto_ambil', 'd_link_foto_ambil', 'd_no_foto_ambil');
                                        setFoto(btn.dataset.fotoKembali, 'd_foto_kembali', 'd_link_foto_kembali', 'd_no_foto_kembali');

                                    } else {

                                        // Menyembunyikan bagian log kunci
                                        sectionLogKunci.classList.add('d-none');

                                    }

                                });
                        </script>

                    </div>
                </div>
            </div>
        </div><br>

        <div class="app-content">
            <div class="container-fluid">
                <!-- Card 1 -->
                <div class="card">
                    <!-- Card Header -->
                    <div class="card-header">
                        <h1>Riwayat Peminjaman</h1>
                        <h5 class="card-title"></h5>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="border rounded-3 overflow-auto">
                            @forelse ($riwayatPeminjaman as $peminjaman)
                                <div class="alert alert-light border mb-1">
                                    {{ optional($peminjaman->user)->name ?? 'Pengguna tidak tersedia'}}
                                    mengajukan peminjaman lab
                                    {{ optional($peminjaman->lab)->nama_lab ?? 'Lab tidak tersedia'}}, {{ $peminjaman->status }}
                                    oleh {{ optional($peminjaman->verifikator)->name ?? 'Belum diverifikasi' }} <br>
                                    <small>
                                        {{ $peminjaman->created_at->format('d-m-Y H:i') }}
                                    </small>
                                </div>
                            @empty
                                <p>Belum ada Notikasi peminjaman apapun</p>
                            @endforelse
                        </div>
                    </div>
                </div><br>

                <div class="card">
                    <!-- Card Header -->
                    <div class="card-header">
                        <h1>Pengguna Baru</h1>
                        <h5 class="card-title"></h5>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="border rounded-3 overflow-auto">
                            @forelse ($penggunaBaru as $user)
                                <div class="alert alert-light border mb-1">
                                    Pengguna baru bernama {{ $user->name }}.<br>
                                    <small>
                                        {{ $user->created_at->format('d-m-Y H:i') }}
                                    </small>
                                </div>
                            @empty
                                <p>Belum ada Pengguna baru</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection