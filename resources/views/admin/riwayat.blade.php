@extends('layout.master')

@section('header')
    <h2>Riwayat</h2>
@endsection

@section('title')

@endsection

@section('card-header')
    <h3>Riwayat Peminjaman</h3>
@endsection

@section('card-body')
    <main class="app-main">
        <div class="app-content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body">
                        <div class="border rounded-3 overflow-auto">
                            <table border="0" class="table table-bordered text-center align-middle mb-0">
                                <thead style="font-weight: bold;">
                                    <tr>
                                        <th>Mahasiswa</th>
                                        <th>Lab</th>
                                        <th>Keperluan</th>
                                        <th>Waktu</th>
                                        <th>Status</th>
                                        <th>Diproses Oleh</th>
                                        <th>Waktu Verifikasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $d)
                                    <tr>
                                        <td><strong>{{ $d->user->name }}</strong><br><p>{{ $d->user->kelas_jurusan }} - {{ $d->user->nim_nip }}</p></td>
                                        <td>{{ $d->lab->nama_lab }}</td>
                                        <td>{{ $d->keperluan }}</td>
                                        <td>
                                            <strong>{{ $d->tanggal_peminjaman }}</strong><br>
                                            <p>{{ $d->jam_mulai }} - {{ $d->jam_selesai }}</p>
                                        </td>
                                        <td>
                                            @if ($d->status === 'disetujui')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif ($d->status === 'pending')
                                                <span class="badge bg-warning">Menunggu</span>
                                            @elseif ($d->status === 'ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-secondary">Belum diajukan</span>
                                            @endif
                                        </td>
                                        <td>{{ $d->verified_by }}</td>
                                        <td>{{ $d->verified_at }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection 