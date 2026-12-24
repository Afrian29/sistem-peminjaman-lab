@extends('layout.master')

@section('header')
    <h4 class="mb-0 fw-bold">Dashboard</h4>
@endsection

@push('styles')
<style>
    .lab-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 1rem;
    }

    .lab-grid-item {
        flex: 0 0 calc((100% - 2rem) / 3);
        max-width: calc((100% - 2rem) / 3);
        display: flex;
    }

    @media (max-width: 991.98px) {
        .lab-grid-item {
            flex: 0 0 calc((100% - 1rem) / 2);
            max-width: calc((100% - 1rem) / 2);
        }
    }

    @media (max-width: 575.98px) {
        .lab-grid-item {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }

    .lab-grid-item > .card {
        width: 100%;
    }
</style>
@endpush

@section('card-header')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 w-100">
        <div>
            <h5 class="card-title mb-0 fw-bold">
                <i class="bi bi-grid-1x2-fill me-2 red-tx"></i>Dashboard Laboratorium
            </h5>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <span class="badge bg-success px-2 py-1">
                Tersedia: {{ $labCards->where('status_key', 'tersedia')->count() }}
            </span>
            <span class="badge bg-primary-subtle text-primary-emphasis px-2 py-1">
                Dipinjam: {{ $labCards->where('status_key', 'dipinjam')->count() }}
            </span>
            <span class="badge bg-info-subtle text-info-emphasis px-2 py-1">
                Terjadwal: {{ $labCards->where('status_key', 'terjadwal')->count() }}
            </span>
            <span class="badge bg-warning text-dark px-2 py-1">
                Maintenance: {{ $labCards->where('status_key', 'maintenance')->count() }}
            </span>
        </div>
    </div>
@endsection

@section('card-body')
    @if ($labCards->isEmpty())
        <div class="card">
            <div class="card-body text-center text-muted py-4">
                Belum ada data laboratorium yang terdaftar.
            </div>
        </div>
    @else
        <div class="lab-grid py-2">
            @foreach ($labCards as $lab)
                @php
                    $sedangDipakai = in_array($lab['status_key'], ['dipinjam', 'terjadwal'], true);
                @endphp

                <div class="lab-grid-item">
                    <div class="card h-100">
                        <div class="card-body p-3 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <div class="fw-bold text-dark">{{ $lab['nama_lab'] }}</div>
                                    <small class="text-secondary">{{ $lab['kapasitas'] }} kursi, {{ $lab['lokasi'] }}</small>
                                </div>

                                @if ($lab['status_key'] === 'maintenance')
                                    <span class="badge bg-warning text-dark px-3 py-2 flex-shrink-0">
                                        Maintenance
                                    </span>
                                @elseif ($lab['status_key'] === 'dipinjam')
                                    <div class="text-end flex-shrink-0">
                                        <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2">
                                            Dipinjam
                                        </span>
                                        <small class="d-block text-secondary mt-1">{{ $lab['tipe'] ?? '' }}</small>
                                    </div>
                                @elseif ($lab['status_key'] === 'terjadwal')
                                    <div class="text-end flex-shrink-0">
                                        <span class="badge bg-info-subtle text-info-emphasis px-3 py-2">
                                            Terjadwal
                                        </span>
                                        <small class="d-block text-secondary mt-1">{{ $lab['tipe'] ?? '' }}</small>
                                    </div>
                                @else
                                    <span class="badge bg-success px-3 py-2 flex-shrink-0">
                                        Tersedia
                                    </span>
                                @endif
                            </div>

                            @if ($sedangDipakai)
                                <div class="border-top pt-2 mt-2 small text-secondary">
                                    <i class="bi bi-people me-1"></i>
                                    Kelas <strong class="text-dark">{{ $lab['kelas'] ?: ($lab['keting_nama'] ?? '-') }}</strong>
                                    @if (!empty($lab['jam']))
                                        &middot; {{ $lab['jam'] }}
                                    @endif
                                </div>
                            @endif

                            <div class="mt-auto pt-2">
                                <button type="button"
                                    class="btn red-outline btn-sm w-100"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailLabModal"
                                    data-lab='@json($lab)'
                                    title="Lihat Detail Laboratorium">
                                    <i class="bi bi-eye me-1"></i> Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Modal Detail Laboratorium & Identitas Ketua Tingkat -->
    <div class="modal fade" id="detailLabModal" tabindex="-1" aria-labelledby="detailLabModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header red-bg">
                    <h5 class="modal-title fw-bold" id="detailLabModalLabel">
                        <i class="bi bi-building me-2"></i><span id="modalLabNama">Detail Laboratorium</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-light text-dark border" id="modalLabKode">-</span>
                        <span class="badge" id="modalLabStatus">-</span>
                    </div>

                    <div id="modalPenggunaanSection" class="d-none mb-3">
                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-2">
                            <i class="bi bi-person-vcard me-1 red-tx"></i>Identitas Ketua Tingkat / Peminjam
                        </h6>
                        <table class="table table-sm table-borderless mb-3">
                            <tbody>
                                <tr>
                                    <td class="text-muted" style="width: 38%;">Nama Lengkap</td>
                                    <td class="fw-semibold" id="modalKetingNama">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">NIM</td>
                                    <td id="modalKetingNim">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kelas / Angkatan</td>
                                    <td id="modalKetingKelas">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">No. Telepon / WA</td>
                                    <td id="modalKetingWa">-</td>
                                </tr>
                            </tbody>
                        </table>

                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-2">
                            <i class="bi bi-calendar-event me-1 red-tx"></i>Informasi Penggunaan
                        </h6>
                        <table class="table table-sm table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted" style="width: 38%;">Tipe</td>
                                    <td id="modalTipe">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Mata Kuliah</td>
                                    <td id="modalMatkul">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Jam Pakai</td>
                                    <td id="modalJam">-</td>
                                </tr>
                                <tr id="modalKeperluanRow" class="d-none">
                                    <td class="text-muted">Keperluan</td>
                                    <td id="modalKeperluan">-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div id="modalInfoLabSection">
                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-2">
                            <i class="bi bi-info-circle me-1 red-tx"></i>Informasi Laboratorium
                        </h6>
                        <table class="table table-sm table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted" style="width: 38%;">Lokasi</td>
                                    <td id="modalLabLokasi">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kapasitas</td>
                                    <td id="modalLabKapasitas">-</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Fasilitas</td>
                                    <td id="modalLabFasilitas">-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('detailLabModal');
        if (!modal) return;

        modal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn || !btn.dataset.lab) return;

            const lab = JSON.parse(btn.dataset.lab);

            document.getElementById('modalLabNama').textContent = lab.nama_lab || '-';
            document.getElementById('modalLabKode').textContent = lab.kode_lab || '-';

            const statusEl = document.getElementById('modalLabStatus');
            statusEl.textContent = lab.status_label || '-';
            statusEl.className = 'badge px-3 py-2 ' + (
                lab.status_key === 'dipinjam' ? 'bg-primary-subtle text-primary-emphasis' :
                lab.status_key === 'terjadwal' ? 'bg-info-subtle text-info-emphasis' :
                lab.status_key === 'maintenance' ? 'bg-warning text-dark' :
                'bg-success text-white'
            );

            document.getElementById('modalLabLokasi').textContent = lab.lokasi || '-';
            document.getElementById('modalLabKapasitas').textContent = (lab.kapasitas ?? 0) + ' Kursi';
            document.getElementById('modalLabFasilitas').textContent = lab.fasilitas || '-';

            const penggunaanSection = document.getElementById('modalPenggunaanSection');
            const sedangDipakai = lab.status_key === 'dipinjam' || lab.status_key === 'terjadwal';

            if (sedangDipakai) {
                penggunaanSection.classList.remove('d-none');

                const namaEl = document.getElementById('modalKetingNama');
                namaEl.textContent = lab.keting_nama || '-';
                if (lab.is_keting && lab.keting_nama) {
                    const badge = document.createElement('span');
                    badge.className = 'badge bg-danger-subtle text-danger ms-2';
                    badge.textContent = 'Ketua Tingkat';
                    namaEl.appendChild(badge);
                }

                document.getElementById('modalKetingNim').textContent = lab.keting_nim || '-';
                document.getElementById('modalKetingKelas').textContent = lab.keting_kelas || lab.kelas || '-';

                const waEl = document.getElementById('modalKetingWa');
                waEl.innerHTML = '';
                if (lab.keting_no_wa) {
                    const cleanNumber = String(lab.keting_no_wa).replace(/[^0-9]/g, '');
                    const waNumber = cleanNumber.startsWith('0') ? '62' + cleanNumber.slice(1) : cleanNumber;
                    const link = document.createElement('a');
                    link.href = 'https://wa.me/' + waNumber;
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                    link.className = 'text-success fw-semibold text-decoration-none';
                    link.innerHTML = '<i class="bi bi-whatsapp me-1"></i>' + lab.keting_no_wa;
                    waEl.appendChild(link);
                } else {
                    waEl.textContent = '-';
                }

                document.getElementById('modalTipe').textContent = lab.tipe || '-';
                document.getElementById('modalMatkul').textContent = lab.mata_kuliah || '-';
                document.getElementById('modalJam').textContent = lab.jam || '-';

                const keperluanRow = document.getElementById('modalKeperluanRow');
                if (lab.keperluan) {
                    keperluanRow.classList.remove('d-none');
                    document.getElementById('modalKeperluan').textContent = lab.keperluan;
                } else {
                    keperluanRow.classList.add('d-none');
                }
            } else {
                penggunaanSection.classList.add('d-none');
            }
        });
    });
</script>
@endpush
