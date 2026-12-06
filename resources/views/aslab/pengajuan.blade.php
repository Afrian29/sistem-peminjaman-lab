@extends('layout.master')

@section('header')
    <!-- <h5 class="mb-0 fw-bold">Pengajuan Peminjaman Lab</h5> -->
@endsection

@section('custom-content')
<main class="app-main">
    <div class="app-content-header py-3">
        <div class="container-fluid"></div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card shadow-sm">
                <div class="card-header d-flex align-items-center">
                    <h5 class="card-title mb-0 fw-bold p-1 flex-grow-1">
                        <i class="bi bi-list-task me-2"></i>Daftar Pengajuan Masuk
                    </h5>
                    <h5 class="card-title mb-0 fw-bold p-2 flex-grow-2">
                        <span class="badge bg-primary">
                            {{ $pengajuans->count() }} Menunggu Verifikasi
                        </span>
                    </h5>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-center align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Peminjam</th>
                                    <th>Lab</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Keperluan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pengajuans as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="text-start">
                                            <div class="fw-semibold">{{ $item->user->name ?? '-' }}</div>
                                            <small class="text-muted">
                                                {{ $item->user->nim_nip ?? '' }}
                                                @if (!empty($item->user->kelas_jurusan))
                                                    · {{ $item->user->kelas_jurusan }}
                                                @endif
                                            </small>
                                        </td>
                                        <td>{{ $item->lab->nama_lab ?? '-' }}</td>
                                        <td>{{ $item->tanggal_peminjaman->format('d M Y') }}</td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}
                                            -
                                            {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                                        </td>
                                        <td class="text-start">{{ $item->keperluan }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-1">
                                                <button type="button"
                                                    class="btn btn-sm btn-success"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#SetujuiModal"
                                                    data-action="{{ route('aslab.pengajuan.setujui', $item) }}"
                                                    data-nama="{{ $item->user->name ?? '-' }} ({{ $item->user->nim_nip ?? '-' }})"
                                                    data-lab="{{ $item->lab->nama_lab ?? '-' }}"
                                                    data-tanggal="{{ $item->tanggal_peminjaman->format('d M Y') }}"
                                                    data-jam="{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}"
                                                    data-keperluan="{{ $item->keperluan }}">
                                                    <i class="bi bi-check-circle"></i> Setujui
                                                </button>

                                                <button type="button"
                                                    class="btn btn-sm btn-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#TolakModal"
                                                    data-action="{{ route('aslab.pengajuan.tolak', $item) }}"
                                                    data-nama="{{ $item->user->name ?? '-' }} ({{ $item->user->nim_nip ?? '-' }})"
                                                    data-lab="{{ $item->lab->nama_lab ?? '-' }}"
                                                    data-tanggal="{{ $item->tanggal_peminjaman->format('d M Y') }}"
                                                    data-jam="{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}"
                                                    data-keperluan="{{ $item->keperluan }}">
                                                    <i class="bi bi-x-circle"></i> Tolak
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                            Tidak ada pengajuan peminjaman yang menunggu verifikasi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Setujui --}}
    <div class="modal fade" id="SetujuiModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog">
            <form id="setujuiForm" action="" method="POST" class="modal-content">
                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Penyetujuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-2 fw-medium">Anda akan menyetujui pengajuan berikut:</p>

                    <div class=" border rounded p-3 mb-3">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="text-muted fw-semibold" style="width: 100px;">Peminjam</td>
                                <td style="width: 15px;">:</td>
                                <td id="setujuiNama" class="fw-semibold"></td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">Lab</td>
                                <td>:</td>
                                <td id="setujuiLab"></td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">Tanggal</td>
                                <td>:</td>
                                <td id="setujuiTanggal"></td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">Jam</td>
                                <td>:</td>
                                <td id="setujuiJam"></td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">Keperluan</td>
                                <td>:</td>
                                <td id="setujuiKeperluan"></td>
                            </tr>
                        </table>
                    </div>

                    <div class="mb-0">
                        <label for="setujui_catatan" class="form-label">Catatan Aslab (Opsional)</label>
                        <textarea name="catatan_aslab" id="setujui_catatan" rows="3" class="form-control"
                            placeholder="Contoh: Silakan ambil kunci di ruang server sebelum jam mulai."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Setujui Peminjaman</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Konfirmasi Tolak --}}
    <div class="modal fade" id="TolakModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog">
            <form id="tolakForm" action="" method="POST" class="modal-content">
                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <h5 class="modal-title">Tolak Pengajuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-2 fw-medium">Anda akan menolak pengajuan berikut:</p>

                    <div class=" border rounded p-3 mb-3">
                        <table class="table table-sm table-borderless mb-0" >
                            <tr>
                                <td class="text-muted fw-semibold" style="width: 100px;">Peminjam</td>
                                <td style="width: 15px;">:</td>
                                <td id="tolakNama" class="fw-semibold"></td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">Lab</td>
                                <td>:</td>
                                <td id="tolakLab"></td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">Tanggal</td>
                                <td>:</td>
                                <td id="tolakTanggal"></td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">Jam</td>
                                <td>:</td>
                                <td id="tolakJam"></td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-semibold">Keperluan</td>
                                <td>:</td>
                                <td id="tolakKeperluan"></td>
                            </tr>
                        </table>
                    </div>

                    <div class="mb-0">
                        <label for="tolak_catatan" class="form-label">
                            Alasan Penolakan <span class="text-danger">*</span>
                        </label>
                        <textarea name="catatan_aslab" id="tolak_catatan" rows="3" class="form-control" required
                            placeholder="Tuliskan alasan penolakan..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Peminjaman</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Notifikasi SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                toast: true,
                position: 'bottom-end',
                icon: 'success',
                title: @json(session('success')),
                showConfirmButton: false,
                timer: 3000,
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: @json(session('error')),
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Validasi Gagal',
                text: @json($errors->first()),
            });
        </script>
    @endif

    {{-- Script pengisian data ke Modal --}}
    <script>
        function isiDetailModal(prefix, btn) {
            document.getElementById(prefix + 'Form').action = btn.dataset.action;
            document.getElementById(prefix + 'Nama').textContent = btn.dataset.nama;
            document.getElementById(prefix + 'Lab').textContent = btn.dataset.lab;
            document.getElementById(prefix + 'Tanggal').textContent = btn.dataset.tanggal;
            document.getElementById(prefix + 'Jam').textContent = btn.dataset.jam;
            document.getElementById(prefix + 'Keperluan').textContent = btn.dataset.keperluan;
        }
        document.getElementById('SetujuiModal').addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;
            isiDetailModal('setujui', btn);
            document.getElementById('setujui_catatan').value = '';
        });
        document.getElementById('TolakModal').addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;
            isiDetailModal('tolak', btn);
            document.getElementById('tolak_catatan').value = '';
        });
    </script>
</main>
@endsection