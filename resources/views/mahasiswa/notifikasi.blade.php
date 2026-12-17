@extends('layout.master')
@section('title')
@section('header')
    <h4 class="mb-0 fw-bold">Notifikasi</h4>
@endsection

@section('card-header')
    <h5 class="mb-0 fw-bold"><i class="bi bi-bell me-2 "></i>Pemberitahuan Terbaru</h5>
@endsection

@section('card-body')
    <div class="list-group list-group-flush">
        @forelse ($notifikasi as $notif)
            @php

                if ($notif->status === 'disetujui') {
                    $warna = 'success';
                    $ikon = 'bi-check-circle-fill';
                    $judul = 'Pengajuan Disetujui';
                    $linkTujuan = route('mahasiswa.beranda');
                } elseif ($notif->status === 'ditolak') {
                    $warna = 'danger';
                    $ikon = 'bi-x-circle-fill';
                    $judul = 'Pengajuan Ditolak';
                    $linkTujuan = route('mahasiswa.riwayat', ['status' => 'ditolak']);
                } else {
                    $warna = 'primary';
                    $ikon = 'bi-key-fill';
                    $judul = 'Peminjaman Selesai';
                    $linkTujuan = route('mahasiswa.riwayat', ['status' => 'selesai']);
                }

            @endphp

            <a href="{{$linkTujuan}}" class="list-group-item list-group-item-action d-flex justify-content-between gap-3 py-3">

                <div class="d-flex gap-3">

                    <i class="bi {{$ikon}} text-{{$warna}} fs-4"></i>

                    <div>
                        <div class="fw-bold text-{{$warna}}">
                            {{$judul}} - {{$notif->lab->nama_lab ?? '-'}}
                        </div>
                        <div class="text-dark">
                            {{$notif->keperluan}} ({{$notif->tanggal_peminjaman->format('d M Y')}},
                            {{ substr($notif->jam_mulai, 0, 5)}} - {{ substr($notif->jam_selesai, 0, 5)}})
                        </div>

                        @if ($notif->catatan_aslab)
                            <small class="text-secondary d-block mt-1"> Catatan Aslab: "{{$notif->catatan_aslab}}"</small>
                        @endif
                        @if ($notif->verifikator)
                            <small class="text-muted"> Oleh {{$notif->verifikator->name}}</small>
                        @endif
                    </div>

                </div>

                <small class="text-muted text-nowrap"> {{$notif->updated_at->diffForHumans()}}</small>

            </a>

        @empty
            <div class="text-center text-secondary py-4">
                <i class="bi bi-bell-slash fs-4 d-block mb-1"></i>
                Belum ada notifikasi baru.
            </div>
        @endforelse
    </div>
@endsection