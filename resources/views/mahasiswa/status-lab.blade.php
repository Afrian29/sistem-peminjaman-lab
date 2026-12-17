@extends('layout.master')

@section('title')

@section('header')
      <h4 class="mb-0 fw-bold">Status Lab</h4>
@endsection



@section('card-header')
     <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Status Ruangan</h5>
@endsection

@section('card-body')

    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead class="heading-table-red">
                <tr>
                    <th>Kode</th>
                    <th>Nama lab</th>
                    <th>Status</th>
                    <th>Kapasitas</th>
                    <th>Lokasi</th>
                    <th>Fasilitas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($labs as $lab)
                    <tr>
                        <td>{{ $lab->kode_lab }}</td>
                        <td>{{ $lab->nama_lab }}</td>
                        <td>
                            @if ($lab->status === \App\Enums\LabStatus::Maintenance)
                                <span class="badge bg-warning text-dark px-3 py-2">
                                    {{ $lab->status->label() }}
                                </span>
                            @elseif (!empty($labDipinjam[$lab->id]))
                                <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2">
                                    Dipinjam
                                </span>
                                <small class="d-block text-secondary mt-1">{{ $labDipinjam[$lab->id]['tipe'] ?? '' }}</small>
                            @elseif (!empty($labTerjadwal[$lab->id]))
                                <span class="badge bg-info-subtle text-info-emphasis px-3 py-2">
                                    Terjadwal
                                </span>
                                <small class="d-block text-secondary mt-1">{{ $labTerjadwal[$lab->id]['tipe'] ?? '' }}</small>
                            @else
                                <span class="badge bg-success px-3 py-2">
                                    {{ $lab->status->label() }}
                                </span>
                            @endif
                        </td>
                        <td>{{ $lab->kapasitas }}</td>
                        <td>{{ $lab->lokasi }}</td>
                        <td>{{ $lab->fasilitas ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-secondary py-4">Belum ada data lab.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="alert alert-warning d-flex align-items-center mb-0" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <span>Lab berstatus maintenance tidak bisa dipinjam sampai Aslab mengubah statusnya kembali menjadi
            tersedia.</span>
    </div>
@endsection