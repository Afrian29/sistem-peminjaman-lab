<?php

namespace App\Services;

use App\Models\JadwalTetap;
use App\Models\Lab;
use App\Models\Peminjaman;

class LabAvailabilityService
{
    /**
     * Nama hari bahasa Indonesia (huruf kecil) sesuai kolom enum 'hari' di jadwal_tetaps.
     */
    public function hariIni(): string
    {
        $hariMap = [
            1 => 'senin',
            2 => 'selasa',
            3 => 'rabu',
            4 => 'kamis',
            5 => 'jumat',
            6 => 'sabtu',
            7 => 'minggu',
        ];

        return $hariMap[now()->dayOfWeekIso];
    }

    /**
     * Lab yang pada jam sekarang sedang dipakai jadwal tetap yang belum dibatalkan.
     *
     * @return array<int, array{kelas: string, jam: string}>
     */
    public function terjadwal(): array
    {
        $jamSekarang = now()->format('H:i:s');
        $tanggalIni = now()->toDateString();

        $peminjamanJadwalHariIni = Peminjaman::where('tipe_peminjaman', 'jadwal_tetap')
            ->whereDate('tanggal_peminjaman', $tanggalIni)
            ->get();

        $hasil = [];
        foreach (JadwalTetap::where('hari', $this->hariIni())->get() as $jadwal) {
            $sedangBerlangsung = $jadwal->jam_mulai <= $jamSekarang && $jadwal->jam_selesai > $jamSekarang;
            if (!$sedangBerlangsung) {
                continue;
            }

            $dibatalkan = $peminjamanJadwalHariIni
                ->where('lab_id', $jadwal->lab_id)
                ->where('jam_mulai', $jadwal->jam_mulai)
                ->where('jam_selesai', $jadwal->jam_selesai)
                ->where('status', 'dibatalkan')
                ->isNotEmpty();

            if ($dibatalkan) {
                continue;
            }

            $kelas = trim(($jadwal->kelas_prodi ?? '') . ' ' . ($jadwal->angkatan ?? ''));
            $hasil[$jadwal->lab_id] = [
                'kelas' => $kelas !== '' ? $kelas : '-',
                'jam' => substr($jadwal->jam_mulai, 0, 5) . '-' . substr($jadwal->jam_selesai, 0, 5),
            ];
        }

        return $hasil;
    }

    /**
     * Lab yang sedang dipinjam: peminjaman non_jadwal yang jamnya berjalan,
     * atau kunci yang belum dikembalikan (tipe apa pun, termasuk yang jamnya sudah lewat).
     *
     * @return array<int, array{kelas: string, jam: string}>
     */
    public function dipinjam(): array
    {
        $jamSekarang = now()->format('H:i:s');
        $tanggalIni = now()->toDateString();

        $peminjamanAktif = Peminjaman::with('user')
            ->where('status', 'disetujui')
            ->where(function ($query) use ($tanggalIni, $jamSekarang) {
                $query->where(function ($q) use ($tanggalIni, $jamSekarang) {
                    $q->where('tipe_peminjaman', 'non_jadwal')
                        ->whereDate('tanggal_peminjaman', $tanggalIni)
                        ->where('jam_mulai', '<=', $jamSekarang)
                        ->where('jam_selesai', '>', $jamSekarang);
                })->orWhereHas('logKunci', function ($q) {
                    $q->where('status_kunci', 'sedang_dipinjam');
                });
            })
            ->get();

        $hasil = [];
        foreach ($peminjamanAktif as $pinjam) {
            $kelas = trim(($pinjam->user->kelas_jurusan ?? '') . ' ' . ($pinjam->user->angkatan ?? ''));
            $hasil[$pinjam->lab_id] = [
                'kelas' => $kelas !== '' ? $kelas : ($pinjam->user->name ?? '-'),
                'jam' => substr($pinjam->jam_mulai, 0, 5) . '-' . substr($pinjam->jam_selesai, 0, 5),
            ];
        }

        return $hasil;
    }

    /**
     * Status keterpakaiAN setiap lab saat ini (tanpa memperhatikan maintenance).
     * Prioritas: dipinjam > terjadwal.
     *
     * @return array<int, array{status: string, label: string, kelas: string, jam: string}>
     */
    public function ringkasan(): array
    {
        $hasil = [];

        foreach ($this->terjadwal() as $labId => $info) {
            $hasil[$labId] = ['status' => 'terjadwal', 'label' => 'Terjadwal'] + $info;
        }

        foreach ($this->dipinjam() as $labId => $info) {
            $hasil[$labId] = ['status' => 'dipinjam', 'label' => 'Dipinjam'] + $info;
        }

        return $hasil;
    }

    /**
     * Jadwal tetap yang belum lewat hari ini per lab (untuk peringatan di panel admin/aslab).
     *
     * @return array<int, array{jumlah: int, jam: string}>
     */
    public function jadwalTersisa(): array
    {
        $jamSekarang = now()->format('H:i:s');
        $tanggalIni = now()->toDateString();

        $peminjamanJadwalHariIni = Peminjaman::where('tipe_peminjaman', 'jadwal_tetap')
            ->whereDate('tanggal_peminjaman', $tanggalIni)
            ->get();

        $hasil = [];
        $jadwals = JadwalTetap::where('hari', $this->hariIni())
            ->where('jam_selesai', '>', $jamSekarang)
            ->orderBy('jam_mulai')
            ->get();

        foreach ($jadwals as $jadwal) {
            $dibatalkan = $peminjamanJadwalHariIni
                ->where('lab_id', $jadwal->lab_id)
                ->where('jam_mulai', $jadwal->jam_mulai)
                ->where('jam_selesai', $jadwal->jam_selesai)
                ->where('status', 'dibatalkan')
                ->isNotEmpty();

            if ($dibatalkan) {
                continue;
            }

            if (!isset($hasil[$jadwal->lab_id])) {
                $hasil[$jadwal->lab_id] = [
                    'jumlah' => 0,
                    'jam' => substr($jadwal->jam_mulai, 0, 5) . '-' . substr($jadwal->jam_selesai, 0, 5),
                ];
            }

            $hasil[$jadwal->lab_id]['jumlah']++;
        }

        return $hasil;
    }

    /**
     * Alasan sebuah lab tidak boleh diubah menjadi maintenance saat ini.
     */
    public function alasanTidakBisaMaintenance(Lab $lab): ?string
    {
        $info = $this->ringkasan()[$lab->id] ?? null;

        if ($info === null) {
            return null;
        }

        if ($info['status'] === 'dipinjam') {
            return "Lab masih dipinjam oleh {$info['kelas']} pada jam {$info['jam']}. Status tidak dapat diubah menjadi Maintenance.";
        }

        return "Lab sedang terjadwal untuk {$info['kelas']} pada jam {$info['jam']}. Status tidak dapat diubah menjadi Maintenance.";
    }
}
