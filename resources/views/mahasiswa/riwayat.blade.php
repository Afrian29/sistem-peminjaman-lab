@extends('layout.master')

@section('header')
    <h2>Riwayat Peminjaman</h2>
@endsection

@section('title')

@section('card-header')
    <h5>Peminjaman yang Sudah Selesai</h5>
@endsection

@section('card-body')
    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Lab</th>
                    <th>Mata Kuliah</th>
                    <th>Waktu</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayats as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->lab->nama_lab }}</td>
                        <td>{{ $item->keperluan }}</td>
                        <td>
                            <div>{{ $item->tanggal_peminjaman->locale('id')->translatedFormat('l, d M Y') }}</div>
                            <small class="text-secondary">
                                {{ substr($item->jam_mulai, 0, 5) }}-{{ substr($item->jam_selesai, 0, 5) }}
                            </small>
                        </td>
                        <td>
                            @if ($item->status === 'selesai')
                                <span class="badge bg-success px-3 py-2">Selesai</span>
                            @elseif ($item->status === 'ditolak')
                                <span class="badge bg-danger px-3 py-2">Ditolak</span>
                            @elseif ($item->status === 'dibatalkan')
                                <span class="badge bg-secondary px-3 py-2">Dibatalkan</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-secondary py-4">Belum ada riwayat peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
