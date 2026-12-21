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
     * Lab yang slotnya sedang berjalan tetapi kuncinya belum diambil.
     * Sumber slotnya bisa jadwal tetap yang belum dibatalkan, atau peminjaman
     * non_jadwal yang sudah disetujui. Tipe peminjamannya ikut dikembalikan
     * agar bisa ditampilkan sebagai teks keterangan di bawah badge status.
     *
     * @return array<int, array{kelas: string, jam: string, tipe: string}>
     */
    public function terjadwal(): array
    {
        $jamSekarang = now()->format('H:i:s');
        $tanggalIni = now()->toDateString();

        // Lab yang kuncinya sedang di luar statusnya Dipinjam, bukan Terjadwal.
        $labKunciKeluar = array_flip(
            Peminjaman::whereHas('logKunci', fn($q) => $q->where('status_kunci', 'sedang_dipinjam'))
                ->pluck('lab_id')
                ->all()
        );

        $peminjamanJadwalHariIni = Peminjaman::with('logKunci')
            ->where('tipe_peminjaman', 'jadwal_tetap')
            ->whereDate('tanggal_peminjaman', $tanggalIni)
            ->get();

        $hasil = [];
        foreach (JadwalTetap::where('hari', $this->hariIni())->get() as $jadwal) {
            $sedangBerlangsung = $jadwal->jam_mulai <= $jamSekarang && $jadwal->jam_selesai > $jamSekarang;
            if (!$sedangBerlangsung || isset($labKunciKeluar[$jadwal->lab_id])) {
                continue;
            }

            if (
                $this->slotJadwalDibatalkan($peminjamanJadwalHariIni, $jadwal)
                || $this->slotJadwalSelesai($peminjamanJadwalHariIni, $jadwal)
            ) {
                continue;
            }

            $kelas = trim(($jadwal->kelas_prodi ?? '') . ' ' . ($jadwal->angkatan ?? ''));
            $hasil[$jadwal->lab_id] = [
                'kelas' => $kelas !== '' ? $kelas : '-',
                'jam' => substr($jadwal->jam_mulai, 0, 5) . '-' . substr($jadwal->jam_selesai, 0, 5),
                'tipe' => 'Jadwal Tetap',
                'mata_kuliah' => $jadwal->mata_kuliah ?? '-',
            ];
        }

        $nonJadwalBerlangsung = Peminjaman::with('user')
            ->where('status', 'disetujui')
            ->where('tipe_peminjaman', 'non_jadwal')
            ->whereDate('tanggal_peminjaman', $tanggalIni)
            ->where('jam_mulai', '<=', $jamSekarang)
            ->where('jam_selesai', '>', $jamSekarang)
            ->whereDoesntHave('logKunci', fn($q) => $q->where('status_kunci', 'sedang_dipinjam'))
            ->get();

        foreach ($nonJadwalBerlangsung as $pinjam) {
            if (isset($hasil[$pinjam->lab_id]) || isset($labKunciKeluar[$pinjam->lab_id])) {
                continue;
            }

            $kelas = trim(($pinjam->user->kelas_jurusan ?? '') . ' ' . ($pinjam->user->angkatan ?? ''));
            $hasil[$pinjam->lab_id] = [
                'kelas' => $kelas !== '' ? $kelas : ($pinjam->user->name ?? '-'),
                'jam' => substr($pinjam->jam_mulai, 0, 5) . '-' . substr($pinjam->jam_selesai, 0, 5),
                'tipe' => 'Non-Jadwal',
                'mata_kuliah' => $pinjam->mata_kuliah ?? '-',
            ];
        }

        return $hasil;
    }

    /**
     * Lab yang kuncinya sudah diambil dan belum dikembalikan, tipe peminjaman
     * apa pun (termasuk yang jamnya sudah lewat). Tipe peminjamannya ikut
     * dikembalikan agar bisa ditampilkan sebagai teks keterangan.
     *
     * @return array<int, array{kelas: string, jam: string, tipe: string}>
     */
    public function dipinjam(): array
    {
        // Kunci yang belum dikembalikan selalu berarti lab sedang dipakai, apa pun
        // status peminjamannya. Ini juga menahan data lama yang terlanjur dibatalkan
        // saat kunci masih di luar agar lab tidak tampil Tersedia.
        $peminjamanAktif = Peminjaman::with('user')
            ->whereHas('logKunci', fn($q) => $q->where('status_kunci', 'sedang_dipinjam'))
            ->get();

        $hasil = [];
        foreach ($peminjamanAktif as $pinjam) {
            $kelas = trim(($pinjam->user->kelas_jurusan ?? '') . ' ' . ($pinjam->user->angkatan ?? ''));
            $hasil[$pinjam->lab_id] = [
                'kelas' => $kelas !== '' ? $kelas : ($pinjam->user->name ?? '-'),
                'jam' => substr($pinjam->jam_mulai, 0, 5) . '-' . substr($pinjam->jam_selesai, 0, 5),
                'tipe' => $pinjam->tipe_peminjaman === 'jadwal_tetap' ? 'Jadwal Tetap' : 'Non-Jadwal',
                'mata_kuliah' => $pinjam->mata_kuliah ?? '-',
            ];
        }

        return $hasil;
    }

    /**
     * Status keterpakaiAN setiap lab saat ini (tanpa memperhatikan maintenance).
     * Prioritas: dipinjam > terjadwal.
     *
     * @return array<int, array{status: string, label: string, kelas: string, jam: string, tipe: string}>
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
            if ($this->slotJadwalDibatalkan($peminjamanJadwalHariIni, $jadwal)) {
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
     * Slot jadwal dianggap batal bila sudah ada penanda batal dan tidak ada lagi konfirmasi aktif
     * (pending/disetujui) pada lab + jam yang sama. Aturan ini sejalan dengan pengecekan bentrok
     * di `storeAjukan`, sehingga badge dan aturan pengajuan tidak pernah berbeda pendapat.
     */
    private function slotJadwalDibatalkan($barisJadwalHariIni, JadwalTetap $jadwal): bool
    {
        $barisSlot = $barisJadwalHariIni
            ->where('lab_id', $jadwal->lab_id)
            ->where('jam_mulai', $jadwal->jam_mulai)
            ->where('jam_selesai', $jadwal->jam_selesai);

        return $barisSlot->where('status', 'dibatalkan')->isNotEmpty()
            && $barisSlot->whereIn('status', ['pending', 'disetujui'])->isEmpty();
    }

    /**
     * Slot jadwal dianggap selesai bila konfirmasinya sudah selesai atau kuncinya
     * sudah dikembalikan, dan tidak ada lagi konfirmasi aktif pada slot yang sama.
     * Tanpa ini, lab yang kuncinya dikembalikan sebelum jam selesai akan tampil
     * Terjadwal lagi padahal sudah kosong.
     */
    private function slotJadwalSelesai($barisJadwalHariIni, JadwalTetap $jadwal): bool
    {
        $barisSlot = $barisJadwalHariIni
            ->where('lab_id', $jadwal->lab_id)
            ->where('jam_mulai', $jadwal->jam_mulai)
            ->where('jam_selesai', $jadwal->jam_selesai);

        $sudahSelesai = $barisSlot->contains(
            fn($baris) => $baris->status === 'selesai'
                || $baris->logKunci?->status_kunci === 'sudah_dikembalikan'
        );

        return $sudahSelesai
            && $barisSlot->whereIn('status', ['pending', 'disetujui'])->isEmpty();
    }

    /**
     * Bentrok pemakaian lab untuk satu kelas dan angkatan pada tanggal dan jam
     * tertentu, di lab mana pun. Mengembalikan pesan alasan bentrok, atau null
     * bila kelas itu bebas pada rentang tersebut.
     *
     * Yang dihitung: peminjaman berstatus $statusPeminjaman, serta slot jadwal
     * tetap kelas itu sendiri yang belum dibatalkan dan belum selesai.
     * Peminjaman non-jadwal terikat ke mahasiswa pengajunya, jadi bila
     * $userId diberikan, peminjaman yang dihitung hanya milik mahasiswa itu;
     * tanpa $userId, peminjaman sekelas dan seangkatan yang dihitung.
     * Jadwal tetap selalu dihitung per kelas dan angkatan karena melibatkan
     * seluruh mahasiswa di kelas tersebut. Jam yang bersentuhan persis
     * (selesai 11:00, mulai 11:00) tidak dianggap bentrok.
     */
    public function bentrokKelas(
        ?string $kelas,
        ?string $angkatan,
        string $tanggal,
        string $jamMulai,
        string $jamSelesai,
        array $statusPeminjaman = ['pending', 'disetujui'],
        ?int $abaikanPeminjamanId = null,
        ?JadwalTetap $abaikanJadwal = null,
        ?int $userId = null,
    ): ?string {
        $jamMulai = strlen($jamMulai) === 5 ? $jamMulai . ':00' : $jamMulai;
        $jamSelesai = strlen($jamSelesai) === 5 ? $jamSelesai . ':00' : $jamSelesai;

        $peminjamanBentrok = Peminjaman::with(['user', 'lab'])
            ->whereDate('tanggal_peminjaman', $tanggal)
            ->whereIn('status', $statusPeminjaman)
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId, fn($q) => $q->whereHas('user', fn($q2) => $q2->where('kelas_jurusan', $kelas)->where('angkatan', $angkatan)))
            ->when($abaikanPeminjamanId, fn($q) => $q->whereKeyNot($abaikanPeminjamanId))
            ->when($abaikanJadwal, fn($q) => $q->whereNot(fn($q2) => $q2
                ->where('tipe_peminjaman', 'jadwal_tetap')
                ->where('lab_id', $abaikanJadwal->lab_id)
                ->where('jam_mulai', $abaikanJadwal->jam_mulai)
                ->where('jam_selesai', $abaikanJadwal->jam_selesai)))
            ->orderBy('jam_mulai')
            ->first();

        if ($peminjamanBentrok) {
            $tipe = $peminjamanBentrok->tipe_peminjaman === 'jadwal_tetap' ? 'Jadwal Tetap' : 'Non-Jadwal';
            $rentang = substr($peminjamanBentrok->jam_mulai, 0, 5) . '-' . substr($peminjamanBentrok->jam_selesai, 0, 5);
            $status = $peminjamanBentrok->status === 'pending' ? 'dalam pengajuan' : 'disetujui';

            if ($userId) {
                return "Anda sudah memiliki peminjaman {$tipe} di {$peminjamanBentrok->lab->nama_lab} pada jam {$rentang} (status {$status}). Satu mahasiswa hanya dapat memakai satu lab pada waktu yang sama.";
            }

            return "Kelas Anda sudah memiliki peminjaman {$tipe} di {$peminjamanBentrok->lab->nama_lab} pada jam {$rentang} oleh {$peminjamanBentrok->user->name} (status {$status}). Satu kelas hanya dapat memakai satu lab pada waktu yang sama.";
        }

        $hariMap = [1 => 'senin', 2 => 'selasa', 3 => 'rabu', 4 => 'kamis', 5 => 'jumat', 6 => 'sabtu', 7 => 'minggu'];
        $hari = $hariMap[\Carbon\Carbon::parse($tanggal)->dayOfWeekIso];

        $jadwalBentrokList = JadwalTetap::with('lab')
            ->where('hari', $hari)
            ->where('kelas_prodi', $kelas)
            ->where('angkatan', $angkatan)
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->when($abaikanJadwal, fn($q) => $q->whereKeyNot($abaikanJadwal->id))
            ->orderBy('jam_mulai')
            ->get();

        if ($jadwalBentrokList->isNotEmpty()) {
            $barisJadwal = Peminjaman::with('logKunci')
                ->where('tipe_peminjaman', 'jadwal_tetap')
                ->whereDate('tanggal_peminjaman', $tanggal)
                ->get();

            foreach ($jadwalBentrokList as $jadwalBentrok) {
                if (
                    $this->slotJadwalDibatalkan($barisJadwal, $jadwalBentrok)
                    || $this->slotJadwalSelesai($barisJadwal, $jadwalBentrok)
                ) {
                    continue;
                }

                $rentang = substr($jadwalBentrok->jam_mulai, 0, 5) . '-' . substr($jadwalBentrok->jam_selesai, 0, 5);

                return "Kelas Anda sudah memiliki jadwal tetap {$jadwalBentrok->mata_kuliah} di {$jadwalBentrok->lab->nama_lab} pada jam {$rentang}. Satu kelas hanya dapat memakai satu lab pada waktu yang sama.";
            }
        }

        return null;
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
