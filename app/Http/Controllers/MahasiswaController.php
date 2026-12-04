<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\JadwalTetap;
use App\Models\LogKunci;
use App\Enums\LabStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    // ==================== List hari untuk menyesuaikan jadwal tetap yng bisa dikonfirmasi ====================

    private function hariIni(): string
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

    // ==================== HALAMAN BERANDA (mahasiswa/beranda) ====================

    public function beranda()
    {
        $mahasiswa = auth()->user();
        $labs = Lab::all();
        $peminjamanAktif = Peminjaman::with(['lab', 'logKunci'])
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'disetujui'])
            ->latest()
            ->first();

        $hariIni = $this->hariIni();
        $tanggalIni = now()->toDateString();

        $jadwalHariIni = JadwalTetap::with('lab')
            ->where('hari', $hariIni)
            ->where('kelas_prodi', $mahasiswa->kelas_jurusan)
            ->where('angkatan', $mahasiswa->angkatan)
            ->orderBy('jam_mulai')
            ->get();

        $peminjamanJadwalHariIni = Peminjaman::where('tipe_peminjaman', 'jadwal_tetap')
            ->whereDate('tanggal_peminjaman', $tanggalIni)
            ->get();

        $statusJadwalSaya = [];
        foreach ($jadwalHariIni as $jadwal) {
            $match = $peminjamanJadwalHariIni
                ->where('user_id', $mahasiswa->id)
                ->where('lab_id', $jadwal->lab_id)
                ->where('jam_mulai', $jadwal->jam_mulai)
                ->where('jam_selesai', $jadwal->jam_selesai)
                ->first();
            $statusJadwalSaya[$jadwal->id] = $match?->status;
        }

        $semuaJadwalHariIni = JadwalTetap::where('hari', $hariIni)->get();
        $labTerjadwal = [];
        foreach ($semuaJadwalHariIni as $jadwal) {
            $dibatalkan = $peminjamanJadwalHariIni
                ->where('lab_id', $jadwal->lab_id)
                ->where('jam_mulai', $jadwal->jam_mulai)
                ->where('jam_selesai', $jadwal->jam_selesai)
                ->where('status', 'dibatalkan')
                ->isNotEmpty();

            if (!$dibatalkan) {
                $labTerjadwal[$jadwal->lab_id][] = $jadwal->kelas_prodi;
            }
        }

        // Hanya tampilkan jadwal tetap yang masih bisa dikonfirmasi hari ini
        $jadwalHariIni = $jadwalHariIni->filter(
            fn ($jadwal) => ($statusJadwalSaya[$jadwal->id] ?? null) === null
        )->values();

        return view('mahasiswa.beranda', compact(
            'mahasiswa',
            'labs',
            'peminjamanAktif',
            'jadwalHariIni',
            'statusJadwalSaya',
            'labTerjadwal'
        ));
    }

    public function konfirmasiJadwal(JadwalTetap $jadwal)
    {
        $this->pastikanJadwalMilikMahasiswa($jadwal);

        if ($jadwal->lab->status === LabStatus::Maintenance) {
            return back()->with('error', 'Laboratorium sedang dalam masa maintenance dan tidak bisa dikonfirmasi.');
        }

        $this->simpanStatusJadwal($jadwal, 'disetujui');

        return redirect()->route('mahasiswa.beranda');
    }

    public function batalkanJadwal(JadwalTetap $jadwal)
    {
        $this->pastikanJadwalMilikMahasiswa($jadwal);
        $this->simpanStatusJadwal($jadwal, 'dibatalkan');

        return redirect()->route('mahasiswa.beranda');
    }

    public function batalkanPeminjaman(Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== auth()->id()) {
            abort(403);
        }

        if (in_array($peminjaman->status, ['pending', 'disetujui'], true)) {
            $peminjaman->update(['status' => 'dibatalkan']);
        }

        return redirect()->route('mahasiswa.beranda')->with('success', 'Peminjaman berhasil dibatalkan.');
    }

    public function ambilKunci(Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== auth()->id()) {
            abort(403);
        }

        if ($peminjaman->status !== 'disetujui') {
            return back()->with('error', 'Kunci hanya dapat diambil jika peminjaman sudah disetujui.');
        }

        LogKunci::updateOrCreate(
            ['peminjaman_id' => $peminjaman->id],
            [
                'nomor_identitas_ktm' => auth()->user()->nim_nip,
                'nama_penitip'        => auth()->user()->name,
                'status_kunci'        => 'sedang_dipinjam',
                'waktu_diambil'       => now(),
            ]
        );

        return redirect()->route('mahasiswa.beranda')->with('success', 'Pengambilan kunci berhasil dicatat.');
    }

    public function kembalikanKunci(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== auth()->id()) {
            abort(403);
        }

        if ($peminjaman->status !== 'disetujui') {
            return back()->with('error', 'Status peminjaman tidak valid untuk pengembalian kunci.');
        }

        $validated = $request->validate([
            'catatan_kondisi' => 'required|string|max:500',
        ]);

        LogKunci::updateOrCreate(
            ['peminjaman_id' => $peminjaman->id],
            [
                'nomor_identitas_ktm' => auth()->user()->nim_nip,
                'nama_penitip'        => auth()->user()->name,
                'status_kunci'        => 'sudah_dikembalikan',
                'waktu_dikembalikan'  => now(),
                'catatan_kondisi'     => $validated['catatan_kondisi'],
            ]
        );

        $peminjaman->update(['status' => 'selesai']);

        return redirect()->route('mahasiswa.beranda')->with('success', 'Kunci berhasil dikembalikan. Peminjaman telah selesai.');
    }

    private function pastikanJadwalMilikMahasiswa(JadwalTetap $jadwal): void
    {
        $mahasiswa = auth()->user();
        if (
            $jadwal->kelas_prodi !== $mahasiswa->kelas_jurusan ||
            $jadwal->angkatan !== $mahasiswa->angkatan ||
            $jadwal->hari !== $this->hariIni()
        ) {
            abort(403, 'Jadwal tetap ini bukan milik kelas Anda hari ini.');
        }
    }

    private function simpanStatusJadwal(JadwalTetap $jadwal, string $status): void
    {
        Peminjaman::updateOrCreate(
            [
                'user_id'            => auth()->id(),
                'lab_id'             => $jadwal->lab_id,
                'tipe_peminjaman'    => 'jadwal_tetap',
                'tanggal_peminjaman' => now()->toDateString(),
                'jam_mulai'          => $jadwal->jam_mulai,
                'jam_selesai'        => $jadwal->jam_selesai,
            ],
            [
                'keperluan' => $jadwal->mata_kuliah,
                'status'    => $status,
            ]
        );
    }

    // ==================== HALAMAN AJUKAN PEMINJAMAN (mahasiswa/ajukan) ====================

    public function ajukan()
    {
        $labs = Lab::all();
        return view('mahasiswa.ajukan', compact('labs'));
    }

    public function storeAjukan(Request $request)
    {
        $validated = $request->validate([
            'lab_id'             => 'required|exists:labs,id',
            'tanggal_peminjaman' => 'required|date',
            'jam_mulai'          => 'required',
            'jam_selesai'        => 'required|after:jam_mulai',
            'keperluan'          => 'required|string|max:200',
        ]);

        $lab = Lab::findOrFail($validated['lab_id']);
        if ($lab->status === LabStatus::Maintenance) {
            return back()->withErrors(['lab_id' => 'Laboratorium ini sedang dalam masa maintenance dan tidak bisa dipinjam.'])->withInput();
        }

        Peminjaman::create([
            'user_id'            => auth()->id(),
            'lab_id'             => $validated['lab_id'],
            'tipe_peminjaman'    => 'non_jadwal',
            'tanggal_peminjaman' => $validated['tanggal_peminjaman'],
            'jam_mulai'          => $validated['jam_mulai'],
            'jam_selesai'        => $validated['jam_selesai'],
            'keperluan'          => $validated['keperluan'],
        ]);

        return redirect()->route('mahasiswa.beranda');
    }

    // ==================== HALAMAN RIWAYAT (mahasiswa/riwayat) ====================

    public function riwayat()
    {
        $riwayats = Peminjaman::with('lab')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['selesai', 'ditolak', 'dibatalkan'])
            ->latest()
            ->get();

        return view('mahasiswa.riwayat', compact('riwayats'));
    }

    // ==================== HALAMAN STATUS LAB (mahasiswa/status-lab) ====================

    public function statusLab()
    {
        $labs = Lab::orderBy('kode_lab')->get();
        return view('mahasiswa.status-lab', compact('labs'));
    }

    // ==================== HALAMAN NOTIFIKASI (mahasiswa/notifikasi) ====================

    public function notifikasi()
    {
        return view('mahasiswa.notifikasi');
    }

    // ==================== HALAMAN AKUN (mahasiswa/akun) ====================

    public function akun()
    {
        $user = auth()->user();
        return view('mahasiswa.akun', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'kelas_jurusan' => ['required', Rule::in(config('akademik.kelas'))],
            'angkatan'      => ['required', Rule::in(config('akademik.angkatan'))],
            'email'         => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'no_wa'         => 'required|numeric|digits_between:10,15',
        ]);

        $user->update($validated);

        return back()->with('success', 'Informasi akun berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|string|min:8|confirmed',
        ], [
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = auth()->user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update([
            'password' => $request->password,
        ]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
