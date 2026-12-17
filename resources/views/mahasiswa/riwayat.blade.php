@extends('layout.master')
@section('title')
@section('header')
    <h4 class="mb-0 fw-bold">Riwayat Peminjaman</h4>
@endsection

@php
    $tabs = ['' => 'Semua', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan'];
    $badges = ['selesai' => 'success', 'ditolak' => 'danger', 'dibatalkan' => 'secondary'];
@endphp

@section('card-header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 w-100">
        <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman Saya</h5>
        <ul class="nav nav-pills sm">
            @foreach ($tabs as $key => $label)
                @php
                    $isActive = ($status ?? '') === $key;
                    $urlTab = $key === '' ? route('mahasiswa.riwayat') : route('mahasiswa.riwayat', ['status' => $key]);
                    $jumlah = $key === '' ? $counts['semua'] : $counts[$key];
                @endphp
                <li class="nav-item">
                    <a class="nav-link py-1 px-3 {{ $isActive ? 'active' : '' }}" href="{{ $urlTab }}">
                        {{ $label }} ({{ $jumlah }})
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endsection

@section('card-body')
    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle mb-0">
            <thead class="heading-table-red">
                <tr>
                    <th>No</th>
                    <th>Lab</th>
                    <th>Keperluan / Mata Kuliah</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayats as $item)
                    @php
                        if ($item->mata_kuliah) {
                            $teksKeperluan = $item->mata_kuliah;
                            if ($item->keperluan && $item->keperluan !== $item->mata_kuliah) {
                                $teksKeperluan .= ' — ' . $item->keperluan;
                            }
                        } else {
                            $teksKeperluan = $item->keperluan;
                        }

                        $detail = [
                            'lab' => $item->lab->nama_lab ?? '-',
                            'tipe' => $item->tipe_peminjaman === 'jadwal_tetap' ? 'Jadwal Tetap' : 'Non Jadwal',
                            'tanggal' => $item->tanggal_peminjaman->locale('id')->translatedFormat('l, d M Y'),
                            'jam' => substr($item->jam_mulai, 0, 5) . ' - ' . substr($item->jam_selesai, 0, 5),
                            'keperluan' => $teksKeperluan,
                            'status' => ucfirst($item->status),
                            'verifikator' => ($item->verifikator->name ?? '-') . ' (' . ($item->verified_at?->format('d M Y H:i') ?? '-') . ')',
                            'catatan' => $item->catatan_aslab ?? '-',
                            'has_kunci' => (bool) $item->logKunci,
                            'status_kunci' => $item->logKunci ? ucwords(str_replace('_', ' ', $item->logKunci->status_kunci)) : '-',
                            'waktu_ambil' => $item->logKunci?->waktu_diambil?->format('d M Y H:i') ?? '-',
                            'waktu_kembali' => $item->logKunci?->waktu_dikembalikan?->format('d M Y H:i') ?? '-',
                            'kondisi' => $item->logKunci?->catatan_kondisi ?? '-',
                        ];
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $detail['lab'] }}</td>
                        <td class="text-start">
                            <div class="fw-semibold">{{ $detail['keperluan'] }}</div>
                            <small class="text-secondary">{{ $detail['tipe'] }}</small>
                        </td>
                        <td>
                            <div>{{ $detail['tanggal'] }}</div>
                            <small class="text-secondary">{{ $detail['jam'] }}</small>
                        </td>
                        <td>
                            <span class="badge bg-{{ $badges[$item->status] ?? 'secondary' }} px-3 py-2">
                                {{ $detail['status'] }}
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#DetailModal" data-detail='@json($detail)'>
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-secondary py-4">
                            <i class="bi bi-inbox fs-4 d-block mb-1"></i>Belum ada riwayat peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Detail --}}
    <div class="modal fade" id="DetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-info-circle me-2"></i>Detail Riwayat Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tbody>
                            <tr>
                                <th width="35%">Lab</th>
                                <td>: <span id="detail_lab"></span></td>
                            </tr>
                            <tr>
                                <th>Tipe Peminjaman</th>
                                <td>: <span id="detail_tipe"></span></td>
                            </tr>
                            <tr>
                                <th>Tanggal & Jam</th>
                                <td>: <span id="detail_tanggal"></span> | <span id="detail_jam"></span></td>
                            </tr>
                            <tr>
                                <th>Keperluan</th>
                                <td>: <span id="detail_keperluan"></span></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>: <span id="detail_status" class="fw-bold"></span></td>
                            </tr>
                            <tr>
                                <th>Diproses Oleh</th>
                                <td>: <span id="detail_verifikator"></span></td>
                            </tr>
                            <tr>
                                <th>Catatan Aslab</th>
                                <td>: <span id="detail_catatan"></span></td>
                            </tr>
                        </tbody>
                        <tbody id="section_log_kunci" class="d-none">
                            <tr>
                                <td colspan="2">
                                    <hr class="my-2">
                                </td>
                            </tr>
                            <tr>
                                <th>Status Kunci</th>
                                <td>: <span id="detail_status_kunci" class="fw-semibold"></span></td>
                            </tr>
                            <tr>
                                <th>Waktu Ambil Kunci</th>
                                <td>: <span id="detail_waktu_ambil"></span></td>
                            </tr>
                            <tr>
                                <th>Waktu Kembali Kunci</th>
                                <td>: <span id="detail_waktu_kembali"></span></td>
                            </tr>
                            <tr>
                                <th>Catatan Kondisi</th>
                                <td>: <span id="detail_kondisi"></span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modalDetail = document.getElementById('DetailModal');

        modalDetail.addEventListener('show.bs.modal', function (event) {
            const tombol = event.relatedTarget;
            const data = JSON.parse(tombol.dataset.detail);

            document.getElementById('detail_lab').textContent = data.lab;
            document.getElementById('detail_tipe').textContent = data.tipe;
            document.getElementById('detail_tanggal').textContent = data.tanggal;
            document.getElementById('detail_jam').textContent = data.jam;
            document.getElementById('detail_keperluan').textContent = data.keperluan;
            document.getElementById('detail_status').textContent = data.status;
            document.getElementById('detail_verifikator').textContent = data.verifikator;
            document.getElementById('detail_catatan').textContent = data.catatan;

            const sectionKunci = document.getElementById('section_log_kunci');
            if (data.has_kunci) {
                sectionKunci.classList.remove('d-none');
                document.getElementById('detail_status_kunci').textContent = data.status_kunci;
                document.getElementById('detail_waktu_ambil').textContent = data.waktu_ambil;
                document.getElementById('detail_waktu_kembali').textContent = data.waktu_kembali;
                document.getElementById('detail_kondisi').textContent = data.kondisi;
            } else {
                sectionKunci.classList.add('d-none');
            }
        });
    </script>
@endsection