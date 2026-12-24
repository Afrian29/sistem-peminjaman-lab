@extends('layout.master')

@section('header')
    <h4 class="mb-0 fw-bold">Beranda</h4>
@endsection

@section('custom-content')
    <style>
        .card-lab-mini .foto-lab {
            height: 110px;
            object-fit: cover;
        }

        .card-lab-mini .card-body {
            padding: 0.75rem;
        }

        @media (max-width: 575.98px) {
            .card-lab-mini .foto-lab {
                height: 100px;
            }
        }
    </style>

    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0"></h3>
            </div>
        </div>

         <div class="app-content">
            <div class="container-fluid">

                <div class="alert alert-info alert-dismissible" role="alert">
                    <i class="bi bi-info-circle me-2"></i>
                    Status lab diperbarui Aslab. Lab berstatus maintenance tidak bisa dipinjam.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" >
                        {{$errors->first()}}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <h6 class="fw-bold text-secondary mb-3">Lab tersedia hari ini</h6>
                <div class="row g-3 mb-4">
                    @forelse ($labs as $lab)
                        @php
                            $fotoLab = $lab->foto_lab ?? $lab->foto ?? null;
                            $infoLab = $labDipinjam[$lab->id] ?? $labTerjadwal[$lab->id] ?? null;
                        @endphp
                        <div class="col-12 col-md-6 col-xl">
                            <div class="card shadow-sm h-100 rounded-3 overflow-hidden card-lab-mini">
                                <!-- foto lab -->
                                <div class="position-relative">
                                    <img src="{{ $fotoLab ? asset('storage/' . $fotoLab) : asset('img/gambarlab.jpeg') }}"
                                        onerror="this.onerror=null;this.src='{{ asset('img/gambarlab.jpeg') }}';"
                                        alt="Foto {{ $lab->nama_lab }}"
                                        class="card-img-top foto-lab">
                                    <!-- status kotak panjang -->
                                    @if ($lab->status === \App\Enums\LabStatus::Maintenance)
                                        <div class="position-absolute bottom-0 start-0 end-0 bg-warning text-dark fw-semibold text-center py-1 small">
                                            Maintenance
                                        </div>
                                    @elseif (!empty($labDipinjam[$lab->id]))
                                        <div class="position-absolute bottom-0 start-0 end-0 bg-primary text-white fw-semibold text-center py-1 small">
                                            Dipinjam
                                            @if (!empty($labDipinjam[$lab->id]['tipe']))
                                                <span class="fw-normal">({{ $labDipinjam[$lab->id]['tipe'] }})</span>
                                            @endif
                                        </div>
                                    @elseif (!empty($labTerjadwal[$lab->id]))
                                        <div class="position-absolute bottom-0 start-0 end-0 bg-info text-dark fw-semibold text-center py-1 small">
                                            Terjadwal
                                            @if (!empty($labTerjadwal[$lab->id]['tipe']))
                                                <span class="fw-normal">({{ $labTerjadwal[$lab->id]['tipe'] }})</span>
                                            @endif
                                        </div>
                                    @else
                                        <div class="position-absolute bottom-0 start-0 end-0 bg-success text-white fw-semibold text-center py-1 small">
                                            Tersedia
                                        </div>
                                    @endif
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <!-- nama lab -->
                                    <h6 class="fw-bold text-dark mb-1">{{ $lab->nama_lab }}</h6>
                                    <!-- lokasi dan kapasitas -->
                                    <small class="text-secondary d-block mb-2">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $lab->lokasi }}
                                        @if (!empty($lab->kapasitas))
                                            · {{ $lab->kapasitas }} kursi
                                        @endif
                                    </small>
                                    <!-- kelas -->
                                    <div class="d-flex justify-content-between gap-2 border-top py-1 small">
                                        <span class="text-secondary flex-shrink-0">Kelas</span>
                                        <span class="fw-semibold text-end text-truncate">
                                            @if ($lab->status === \App\Enums\LabStatus::Maintenance)
                                                -
                                            @elseif ($infoLab)
                                                {{ $infoLab['kelas'] ?? '-' }}
                                            @else
                                                -
                                            @endif
                                        </span>
                                    </div>
                                    <!-- mata kuliah -->
                                    <div class="d-flex justify-content-between gap-2 border-top py-1 small">
                                        <span class="text-secondary flex-shrink-0">Mata Kuliah</span>
                                        <span class="fw-semibold text-end text-truncate">
                                            @if ($lab->status === \App\Enums\LabStatus::Maintenance)
                                                -
                                            @elseif ($infoLab)
                                                {{ $infoLab['mata_kuliah'] ?? '-' }}
                                            @else
                                                -
                                            @endif
                                        </span>
                                    </div>
                                    <!-- waktu -->
                                    <div class="d-flex justify-content-between gap-2 border-top border-bottom py-1 mb-2 small">
                                        <span class="text-secondary flex-shrink-0">Waktu</span>
                                        <span class="fw-semibold text-end text-nowrap">
                                            @if ($lab->status === \App\Enums\LabStatus::Maintenance)
                                                -
                                            @elseif ($infoLab)
                                                {{ str_replace('-', ' - ', $infoLab['jam']) }}
                                            @else
                                                -
                                            @endif
                                        </span>
                                    </div>
                                    <!-- aksi -->
                                    <button type="button" class="btn red-outline btn-sm w-100 mt-auto"
                                        data-bs-toggle="modal" data-bs-target="#modalJadwal{{ $lab->id }}"
                                        title="Lihat Jadwal Terbooking">
                                        <i class="bi bi-eye me-1"></i> Lihat Jadwal
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center text-muted py-4">
                                    Belum ada data laboratorium yang terdaftar.
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if ($peminjamanAktifs->isNotEmpty())
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Status Peminjaman</h5>
                        </div>
                        <div class="card-body">
                            @foreach ($peminjamanAktifs as $peminjamanAktif)
                                <div class="d-flex justify-content-between align-items-start mb-4">
                                    <div class="row flex-grow-1 me-3 g-3">
                                        <div class="col-md-6">
                                            <small class="text-secondary d-block">Mata kuliah</small>
                                            <h5 class="fw-bold mb-0 text-dark">{{ $peminjamanAktif->mata_kuliah ?? $peminjamanAktif->keperluan }}</h5>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-secondary d-block">Tanggal</small>
                                            <div class="fw-bold text-dark">
                                                {{ $peminjamanAktif->tanggal_peminjaman->locale('id')->translatedFormat('l, d M Y') }}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-secondary d-block">Lab</small>
                                            <div class="fw-bold text-dark">{{ $peminjamanAktif->lab->nama_lab }}</div>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-secondary d-block">Jam</small>
                                            <div class="fw-bold text-dark">
                                                {{ substr($peminjamanAktif->jam_mulai, 0, 5) }}-{{ substr($peminjamanAktif->jam_selesai, 0, 5) }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0">
                                        @if ($peminjamanAktif->status === 'disetujui')
                                            <span class="badge bg-success-subtle text-success-emphasis px-3 py-2 rounded-2">
                                                Disetujui
                                            </span>
                                            @if ($peminjamanAktif->tanggal_peminjaman->isTomorrow())
                                                <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2 rounded-2">
                                                    Besok
                                                </span>
                                            @endif
                                        @elseif ($peminjamanAktif->status === 'pending')
                                            <span class="badge bg-warning text-dark px-3 py-2 rounded-2">
                                                Pending
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if ($peminjamanAktif->status === 'disetujui')
                                    @if ($peminjamanAktif->logKunci?->status_kunci === 'sedang_dipinjam')
                                        <div>
                                            <button type="button" class="btn red-bg w-100 py-2 fw-medium"
                                                data-bs-toggle="modal" data-bs-target="#kembalikanKunciModal-{{ $peminjamanAktif->id }}">
                                                Kembalikan Kunci
                                            </button>
                                        </div>
                                    @elseif ($peminjamanAktif->tanggal_peminjaman->isToday()
                                        && \Carbon\Carbon::parse($peminjamanAktif->jam_selesai)->isFuture())
                                        @php
                                            $menitLebihAwal = $peminjamanAktif->tipe_peminjaman === 'jadwal_tetap'
                                                ? $menitAmbilKunciSebelumJadwalTetap
                                                : 0;
                                            $waktuBolehAmbilKunci = \Carbon\Carbon::parse($peminjamanAktif->jam_mulai)
                                                ->subMinutes($menitLebihAwal);
                                            $belumMulai = now()->lt($waktuBolehAmbilKunci);
                                        @endphp
                                        @if ($belumMulai)
                                            <small class="text-secondary d-block mb-2">
                                                Kunci dapat diambil mulai pukul {{ $waktuBolehAmbilKunci->format('H:i') }}@if ($menitLebihAwal > 0) ({{ $menitLebihAwal }} menit sebelum jadwal)@endif.
                                            </small>
                                        @endif
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <button type="button" class="btn red-bg w-100 py-2 fw-medium"
                                                    data-bs-toggle="modal" data-bs-target="#ambilKunciModal-{{ $peminjamanAktif->id }}"
                                                    {{ $belumMulai ? 'disabled' : '' }}>
                                                    Ambil Kunci
                                                </button>
                                            </div>
                                            <div class="col-md-6">
                                                <form action="{{ route('mahasiswa.peminjaman.batalkan', $peminjamanAktif) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn red-outline w-100 py-2 fw-medium">
                                                        Batalkan
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        <div>
                                            <small class="text-secondary d-block mb-2">
                                                @if ($peminjamanAktif->tanggal_peminjaman->isToday())
                                                    Waktu peminjaman sudah berakhir, kunci tidak dapat diambil lagi.
                                                @else
                                                    Kunci baru dapat diambil pada tanggal peminjaman.
                                                @endif
                                            </small>
                                            <form action="{{ route('mahasiswa.peminjaman.batalkan', $peminjamanAktif) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn red-outline w-100 py-2 fw-medium">
                                                    Batalkan
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @else
                                    <div>
                                        <form action="{{ route('mahasiswa.peminjaman.batalkan', $peminjamanAktif) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn red-outline w-100 py-2 fw-medium">
                                                Batalkan
                                            </button>
                                        </form>
                                    </div>
                                @endif

                                @if (!$loop->last)
                                    <hr class="my-4">
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Jadwal tetap kelas Anda</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $isKeting = auth()->user()->hasRole('Ketua Tingkat');
                            $kelompokJadwal = [
                                'Hari ini' => $jadwalHariIni,
                                'Besok' => $jadwalBesok,
                            ];
                        @endphp
                        @foreach ($kelompokJadwal as $labelHari => $daftarJadwal)
                            <h6 class="fw-bold text-secondary mt-2 mb-1">{{ $labelHari }}</h6>
                            @forelse ($daftarJadwal as $jadwal)
                                @php
                                    $sudahMulai = $labelHari === 'Hari ini'
                                        && $jadwal->jam_mulai <= now()->format('H:i:s');
                                    $tanggalSlot = $labelHari === 'Hari ini'
                                        ? now()->toDateString()
                                        : now()->addDay()->toDateString();
                                    $sudahDikonfirmasi = in_array(
                                        $tanggalSlot . '|' . $jadwal->lab_id . '|' . $jadwal->jam_mulai . '|' . $jadwal->jam_selesai,
                                        $slotSudahDikonfirmasi,
                                        true
                                    );
                                @endphp
                            <div class="d-flex justify-content-between align-items-center gap-2 py-2">
                                <div>
                                    <div class="fw-bold text-dark">{{ $jadwal->mata_kuliah }}</div>
                                    <small class="text-secondary">
                                        {{ $jadwal->lab->nama_lab }} &middot; {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} &middot; {{ $jadwal->dosen_pengampu }}
                                    </small>
                                    @if ($jadwal->lab->status === \App\Enums\LabStatus::Maintenance)
                                        <small class="text-danger d-block">Lab sedang maintenance — jadwal tidak dapat dikonfirmasi.</small>
                                    @endif
                                    @if ($sudahDikonfirmasi)
                                        <small class="text-success d-block">Sudah dikonfirmasi Ketua Tingkat.</small>
                                    @elseif (!$isKeting)
                                        <small class="text-danger d-block">Hanya Ketua Tingkat yang dapat mengonfirmasi jadwal.</small>
                                    @endif
                                    @if ($sudahMulai && !$sudahDikonfirmasi)
                                        <small class="text-danger d-block">Jadwal sudah mulai, konfirmasi ditutup.</small>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    <form action="{{ route('mahasiswa.jadwal.konfirmasi', $jadwal) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn red-bg btn-sm"
                                            {{ !$isKeting || $sudahMulai || $sudahDikonfirmasi || $jadwal->lab->status === \App\Enums\LabStatus::Maintenance ? 'disabled' : '' }}
                                            title="{{ $sudahMulai ? 'Jadwal sudah mulai, konfirmasi ditutup' : (!$isKeting ? 'Hanya Ketua Tingkat yang dapat mengonfirmasi jadwal' : '') }}">
                                            Konfirmasi Jadwal
                                        </button>
                                    </form>
                                    <form action="{{ route('mahasiswa.jadwal.batalkan', $jadwal) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn red-outline btn-sm"
                                            {{ !$isKeting ? 'disabled' : '' }}
                                            title="{{ !$isKeting ? 'Hanya Ketua Tingkat yang dapat membatalkan jadwal' : '' }}">
                                            Batalkan
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @if (!$loop->last)
                                <hr class="my-2">
                            @else
                                <div class="mb-3"></div>
                            @endif
                            @empty
                                <p class="text-muted text-center my-3">Belum ada jadwal tetap untuk {{ strtolower($labelHari) }}.</p>
                            @endforelse
                        @endforeach

                        <a href="{{ route('mahasiswa.ajukan') }}" class="btn red-bg w-100 fw-medium">
                            Ajukan Baru
                        </a>
                    </div>
                </div>

            </div>
        </div>

        @foreach ($peminjamanAktifs->where('status', 'disetujui') as $peminjamanAktif)
            {{-- Modal Konfirmasi Pengambilan Kunci --}}
            <div class="modal fade" id="ambilKunciModal-{{ $peminjamanAktif->id }}" tabindex="-1" data-bs-backdrop="static">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('mahasiswa.peminjaman.ambil-kunci', $peminjamanAktif) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body p-4">
                                <h5 class="fw-bold mb-2">Konfirmasi Pengambilan Kunci</h5>
                                <p class="text-secondary mb-4">
                                    Taruh KTM fisik Anda di meja kunci depan Ruang Server. Waktu pengambilan dicatat otomatis oleh sistem.
                                </p>

                                <!-- bukti pengambilan -->
                                <div class="mb-4">
                                    <label for="foto_ambil_{{$peminjamanAktif->id}}" class="form-label fw-semibold">
                                        Foto Bukti Pengambilan Kunci <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" id="foto_ambil_{{$peminjamanAktif->id}}" name="foto_ambil" class="form-control preview-foto" accept="image/*" required>
                                    <small class="text-muted d-block">Format: JPG, PNG, WEBP. Maksimal 2 MB.</small>
                                    <div class="text-center mt-2">
                                        <img src="" alt="Preview Foto" class="img-thumbnail mt-2 d-none" style="max-height: 280px;">
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <button type="button" class="btn red-outline w-100 py-2" data-bs-dismiss="modal">
                                            Batal
                                        </button>
                                    </div>
                                    <div class="col-6">
                                            <button type="submit" class="btn red-bg w-100 py-2 fw-medium">
                                                Ya, Ambil Kunci
                                            </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Modal Kembalikan Kunci --}}
            <div class="modal fade" id="kembalikanKunciModal-{{ $peminjamanAktif->id }}" tabindex="-1" data-bs-backdrop="static">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header d-block">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="modal-title fw-bold mb-0">Kembalikan Kunci</h5>
                                    <small class="text-secondary">Pengembalian di meja depan Ruang Server</small>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                        </div>
                        <form action="{{ route('mahasiswa.peminjaman.kembalikan-kunci', $peminjamanAktif) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="border rounded-2 p-3 mb-3">
                                    <h6 class="fw-bold mb-3">Ringkasan peminjaman</h6>
                                    <div class="row mb-2">
                                        <div class="col-4 text-secondary small">Mata kuliah</div>
                                        <div class="col-8 fw-medium">{{ $peminjamanAktif->mata_kuliah ?? $peminjamanAktif->keperluan }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-4 text-secondary small">Lab</div>
                                        <div class="col-8 fw-medium">{{ $peminjamanAktif->lab->nama_lab }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-4 text-secondary small">Waktu</div>
                                        <div class="col-8 fw-medium">
                                            {{ $peminjamanAktif->tanggal_peminjaman->locale('id')->translatedFormat('l, d F Y') }},
                                            {{ substr($peminjamanAktif->jam_mulai, 0, 5) }}-{{ substr($peminjamanAktif->jam_selesai, 0, 5) }}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 text-secondary small">Status kunci</div>
                                        <div class="col-8 fw-medium">Sedang dipinjam</div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="catatan_kondisi_{{ $peminjamanAktif->id }}" class="form-label fw-semibold">
                                        Catatan kondisi lab
                                    </label>
                                    <textarea id="catatan_kondisi_{{ $peminjamanAktif->id }}" name="catatan_kondisi" rows="3" class="form-control"
                                        placeholder="tulis disini kondisi lab terakhir sebelum mengembalikan kunci"></textarea>
                                </div>

                                <!-- bukti pengembalian -->
                                <div class="mb-3">
                                    <label for="foto_kembali_{{$peminjamanAktif->id}}" class="form-label fw-semibold">
                                        Foto Bukti Pengembalian Kunci <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" id="foto_kembali_{{$peminjamanAktif->id}}" name="foto_kembali" class="form-control preview-foto" accept="image/*" required>
                                    <small class="text-muted d-block">Format: JPG, PNG, WEBP. Maksimal 2 MB.</small>
                                    <div class="text-center mt-2">
                                        <img src="" alt="Preview Foto" class="img-thumbnail mt-2 d-none" style="max-height: 280px;">
                                    </div>
                                </div>

                                <div class="alert alert-warning d-flex align-items-center mb-0" role="alert">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <span>Ambil kembali KTM Anda dari meja kunci sebelum meninggalkan Ruang Server.</span>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn red-outline" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn red-bg fw-medium px-4">
                                    Konfirmasi Pengembalian
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Modal Lihat Jadwal Terbooking Per Lab --}}
        @foreach ($labs as $lab)
            @php
                $jadwalTerbooking = $lab->peminjamans->sortBy('jam_mulai');
                $slotTerbooking = $jadwalTerbooking
                    ->map(fn($p) => $p->jam_mulai . '|' . $p->jam_selesai)
                    ->all();
                $jadwalTetapLab = $lab->jadwalTetaps
                    ->filter(fn($j) => !in_array($j->jam_mulai . '|' . $j->jam_selesai, $slotTerbooking, true))
                    ->filter(fn($j) => !in_array($tanggalIni . '|' . $lab->id . '|' . $j->jam_mulai . '|' . $j->jam_selesai, $slotDibatalkan, true));
            @endphp
            <div class="modal fade" id="modalJadwal{{ $lab->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content rounded-4 border-0 shadow">
                        <div class="modal-header red-bg">
                            <h5 class="modal-title fw-bold">
                                <i class="bi bi-clock-history me-2"></i>Jadwal Terbooking — {{ $lab->nama_lab }}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            @if ($jadwalTerbooking->isEmpty() && $jadwalTetapLab->isEmpty())
                                <div class="text-center py-4 text-secondary">
                                    <b>Belum ada jadwal yang dibooking hari ini.</b>
                                    <p class="small mb-0">Ruangan lab ini tersedia sepanjang hari.</p>
                                </div>
                            @else
                                <p class="small text-secondary mb-3">
                                    Berikut adalah daftar jam yang sudah terjadwal maupun dipesan
                                    agar tidak terjadi bentrok jadwal:
                                </p>
                                <div class="border rounded-2 overflow-auto">
                                    <table class="table table-bordered text-center align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Jam</th>
                                                <th>Kelas</th>
                                                <th>Mata Kuliah</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($jadwalTerbooking as $jadwal)
                                                <tr>
                                                    <td class="fw-bold">
                                                        {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}
                                                    </td>
                                                    <td>{{ $jadwal->user?->kelas_jurusan ?? '-' }}</td>
                                                    <td>{{ $jadwal->mata_kuliah ?? '-' }}</td>
                                                    <td>
                                                        @if ($jadwal->status === 'disetujui')
                                                            <span class="badge bg-primary px-3 py-2">Disetujui</span>
                                                        @else
                                                            <span class="badge bg-info text-dark px-3 py-2">Dalam Pengajuan</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @foreach ($jadwalTetapLab as $jadwal)
                                                <tr>
                                                    <td class="fw-bold">
                                                        {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}
                                                    </td>
                                                    <td>{{ trim(($jadwal->kelas_prodi ?? '') . ' ' . ($jadwal->angkatan ?? '')) ?: '-' }}</td>
                                                    <td>{{ $jadwal->mata_kuliah ?? '-' }}</td>
                                                    <td>
                                                        <span class="badge bg-info-subtle text-info-emphasis px-3 py-2">Terjadwal</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn red-outline rounded-3" data-bs-dismiss="modal">Tutup</button>
                            <a href="{{ route('mahasiswa.ajukan') }}" class="btn red-bg rounded-3">Ajukan Peminjaman</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <script>
            document.addEventListener('change', e => {
                if (!e.target.matches('.preview-foto')) return;

                const file = e.target.files[0];
                const img = e.target.parentElement.querySelector('img');

                if (file) {
                    img.src = URL.createObjectURL(file);
                    img.classList.remove('d-none');
                } else {
                    img.src = "";
                    img.classList.add('d-none');
                }
            });
        </script>
    </main>
@endsection
