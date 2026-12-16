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
                <li class="nav-item">
                    <a class="nav-link py-1 px-3 {{ ($status ?? '') === $key ? 'active' : '' }}"
                        href="{{ route('mahasiswa.riwayat', $key ? ['status' => $key] : []) }}">
                        {{ $label }} ({{ $counts[$key ?: 'semua'] }})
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
                        $detail = [
                            'lab' => $item->lab->nama_lab ?? '-',
                            'tipe' => $item->tipe_peminjaman === 'jadwal_tetap' ? 'Jadwal Tetap' : 'Non Jadwal',
                            'tanggal' => $item->tanggal_peminjaman->locale('id')->translatedFormat('l, d M Y'),
                            'jam' => substr($item->jam_mulai, 0, 5) . ' - ' . substr($item->jam_selesai, 0, 5),
                            'keperluan' => $item->mata_kuliah ? ($item->mata_kuliah . ($item->keperluan !== $item->mata_kuliah ? ' — ' . $item->keperluan : '')) : $item->keperluan,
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
                        <td><span
                                class="badge bg-{{ $badges[$item->status] ?? 'secondary' }} px-3 py-2">{{ $detail['status'] }}</span>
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
                        <td colspan="6" class="text-secondary py-4"><i class="bi bi-inbox fs-4 d-block mb-1"></i>Belum ada
                            riwayat peminjaman.</td>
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
                                <td>: <span data-field="lab"></span></td>
                            </tr>
                            <tr>
                                <th>Tipe Peminjaman</th>
                                <td>: <span data-field="tipe"></span></td>
                            </tr>
                            <tr>
                                <th>Tanggal & Jam</th>
                                <td>: <span data-field="tanggal"></span> | <span data-field="jam"></span></td>
                            </tr>
                            <tr>
                                <th>Keperluan</th>
                                <td>: <span data-field="keperluan"></span></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>: <span data-field="status" class="fw-bold"></span></td>
                            </tr>
                            <tr>
                                <th>Diproses Oleh</th>
                                <td>: <span data-field="verifikator"></span></td>
                            </tr>
                            <tr>
                                <th>Catatan Aslab</th>
                                <td>: <span data-field="catatan"></span></td>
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
                                <td>: <span data-field="status_kunci" class="fw-semibold"></span></td>
                            </tr>
                            <tr>
                                <th>Waktu Ambil Kunci</th>
                                <td>: <span data-field="waktu_ambil"></span></td>
                            </tr>
                            <tr>
                                <th>Waktu Kembali Kunci</th>
                                <td>: <span data-field="waktu_kembali"></span></td>
                            </tr>
                            <tr>
                                <th>Catatan Kondisi</th>
                                <td>: <span data-field="kondisi"></span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Tutup</button></div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('DetailModal').addEventListener('show.bs.modal', e => {
            const data = JSON.parse(e.relatedTarget.dataset.detail);
            // Isi elemen otomatis berdasarkan nama key
            Object.entries(data).forEach(([key, val]) => {
                const el = document.querySelector(`[data-field="${key}"]`);
                if (el) el.textContent = val;
            });
            document.getElementById('section_log_kunci').classList.toggle('d-none', !data.has_kunci);
        });
    </script>
@endsection