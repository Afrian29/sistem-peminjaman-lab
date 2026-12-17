@extends('layout.master')
@section('title')
@section('header')
    <h4 class="mb-0 fw-bold">Notifikasi</h4>
@endsection

@php
    $meta = [
        'disetujui' => ['color' => 'success', 'icon' => 'check-circle-fill', 'judul' => 'Pengajuan Disetujui'],
        'ditolak' => ['color' => 'danger', 'icon' => 'x-circle-fill', 'judul' => 'Pengajuan Ditolak'],
        'selesai' => ['color' => 'primary', 'icon' => 'key-fill', 'judul' => 'Peminjaman Selesai'],
    ];
@endphp

@section('card-header')
    <h5 class="mb-0 fw-bold"><i class="bi bi-bell me-2 "></i>Pemberitahuan Terbaru</h5>
@endsection

@section('card-body')
    <div class="list-group list-group-flush">
        @forelse ($notifikasi as $item)
            @php 
                $m = $meta[$item->status]; 
            @endphp

            <a href="{{ $item->status === 'disetujui' ? route('mahasiswa.beranda') : route('mahasiswa.riwayat', ['status' => $item->status]) }}"
                class="list-group-item list-group-item-action d-flex justify-content-between align-items-start gap-3 py-3">

                <div class="d-flex gap-3">
                    <i class="bi bi-{{ $m['icon'] }} text-{{ $m['color'] }} fs-4"></i>

                    <div>
                        <div class="fw-bold text-{{ $m['color'] }}"> {{ $m['judul'] }} - {{ $item->lab->nama_lab ?? '-'}}</div>
                        <div class="text-dark">
                            {{$item->keperluan}} ({{ $item->tanggal_peminjaman->format('d M Y') }},
                            {{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }})
                        </div>
                        @if ($item->catatan_aslab)
                            <small class="text-secondary d-block mt-1">Catatan Aslab: "{{ $item->catatan_aslab }}"</small>
                        @endif
                        @if ($item->verifikator)
                            <small class="text-muted">Oleh {{ $item->verifikator->name }}</small>
                        @endif
                    </div>
                </div>
                <small class="text-muted text-nowrap">{{ $item->updated_at->diffForHumans() }}</small>
            </a>
        @empty
            <div class="text-center text-secondary py-4">
                <i class="bi bi-bell-slash fs-4 d-block mb-1"></i>
                Belum ada notifikasi baru.
            </div>
        @endforelse
    </div>
@endsection