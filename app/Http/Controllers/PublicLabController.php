<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\Peminjaman;
use App\Services\LabAvailabilityService;
use Illuminate\Http\Request;

class PublicLabController extends Controller
{
    public function homepage(){
        $lab = Lab::with([
            'peminjamans'=> function ($query){
                $query->whereDate('tanggal_peminjaman', today())->whereIn('status',['pending','disetujui'])->latest();
            },'peminjamans.user',
        ])->orderBy('kode_lab')->get();
        // Sumber status yang sama dengan beranda mahasiswa, agar homepage dan
        // beranda tidak pernah berbeda pendapat soal status lab.

    $availability = app(LabAvailabilityService::class);
    $statusLabHomepage = [];

    foreach ($availability->dipinjam() as $labId => $info) {
        $statusLabHomepage[$labId] = [
            'status' => 'dipinjam',
            'label' => 'Dipinjam',
        ] + $info;
    }

    $jamSekarang = now()->format('H:i:s');

    foreach ($lab as $item) {
        if (isset($statusLabHomepage[$item->id])) {
            continue;
        }

        $peminjamanAktif = $item->peminjamans->first(
            fn ($p) => $p->status === 'disetujui'
                && $p->jam_mulai <= $jamSekarang
                && $p->jam_selesai > $jamSekarang
        );

        if (!$peminjamanAktif) {
            continue;
        }

        $kelas = trim(
            ($peminjamanAktif->user?->kelas_jurusan ?? '') . ' ' .
            ($peminjamanAktif->user?->angkatan ?? '')
        );

        $statusLabHomepage[$item->id] = [
            'status' => 'terjadwal',
            'label' => 'Terjadwal',
            'kelas' => $kelas !== '' ? $kelas : ($peminjamanAktif->user?->name ?? '-'),
            'jam' => substr($peminjamanAktif->jam_mulai, 0, 5) . '-' .
                substr($peminjamanAktif->jam_selesai, 0, 5),
            'tipe' => $peminjamanAktif->tipe_peminjaman === 'jadwal_tetap'
                ? 'Jadwal Tetap'
                : 'Non-Jadwal',
            'mata_kuliah' => $peminjamanAktif->mata_kuliah ?? '-',
        ];
    }
        return view('welcome', compact('lab', 'statusLabHomepage'));
    }
}
