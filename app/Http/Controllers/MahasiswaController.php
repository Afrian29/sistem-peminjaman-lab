<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\JadwalTetap;
use App\Models\LogKunci;
use App\Enums\LabStatus;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    // ==================== List hari untuk menyesuaikan jadwal tetap yng bisa dikonfirmasi ====================

    private function hariDariTanggal(CarbonInterface $tanggal): string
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

        return $hariMap[$tanggal->dayOfWeekIso];
    }

    private function hariIni(): string
    {
        return $this->hariDariTanggal(now());
    }

    // ==================== HALAMAN BERANDA (mahasiswa/beranda) ====================

    public function beranda()
    {
        $mahasiswa = auth()->user();
        $labs = Lab::all();
        $peminjamanAktifs = Peminjaman::with(['lab', 'logKunci'])
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'disetujui'])
            ->orderBy('tanggal_peminjaman')
            ->orderBy('jam_mulai')
            ->get();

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
        $jamSekarang = now()->format('H:i:s');
        $labTerjadwal = [];
        foreach ($semuaJadwalHariIni as $jadwal) {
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

            if (!$dibatalkan) {
                $kelas = trim(($jadwal->kelas_prodi ?? '') . ' ' . ($jadwal->angkatan ?? ''));
                $labTerjadwal[$jadwal->lab_id] = [
                    'kelas' => $kelas !== '' ? $kelas : '-',
                    'jam' => substr($jadwal->jam_mulai, 0, 5) . '-' . substr($jadwal->jam_selesai, 0, 5),
                ];
            }
        }

        // Cek lab yang sedang dipakai pada jam sekarang atau kuncinya masih dipinjam (non-jadwal)
        $peminjamanAktifSekarang = Peminjaman::with('user')
            ->where('tipe_peminjaman', 'non_jadwal')
            ->where('status', 'disetujui')
            ->where(function ($query) use ($tanggalIni, $jamSekarang) {
                $query->where(function ($q) use ($tanggalIni, $jamSekarang) {
                    $q->whereDate('tanggal_peminjaman', $tanggalIni)
                        ->where('jam_mulai', '<=', $jamSekarang)
                        ->where('jam_selesai', '>', $jamSekarang);
                })->orWhereHas('logKunci', function ($q) {
                    $q->where('status_kunci', 'sedang_dipinjam');
                });
            })
            ->get();

        $labDipinjam = [];
        foreach ($peminjamanAktifSekarang as $pinjam) {
            $kelas = trim(($pinjam->user->kelas_jurusan ?? '') . ' ' . ($pinjam->user->angkatan ?? ''));
            $labDipinjam[$pinjam->lab_id] = [
                'kelas' => $kelas !== '' ? $kelas : ($pinjam->user->name ?? '-'),
                'jam' => substr($pinjam->jam_mulai, 0, 5) . '-' . substr($pinjam->jam_selesai, 0, 5),
            ];
        }

        // Hanya tampilkan jadwal tetap yang masih bisa dikonfirmasi hari ini dan jamnya belum lewat
        $jadwalHariIni = $jadwalHariIni->filter(
            fn($jadwal) => ($statusJadwalSaya[$jadwal->id] ?? null) === null
                && $jadwal->jam_selesai > $jamSekarang
        )->values();

        return view('mahasiswa.beranda', compact(
            'mahasiswa',
            'labs',
            'peminjamanAktifs',
            'jadwalHariIni',
            'statusJadwalSaya',
            'labTerjadwal',
            'labDipinjam'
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

    public function ambilKunci(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== auth()->id()) {
            abort(403);
        }

        if ($peminjaman->status !== 'disetujui') {
            return back()->with('error', 'Kunci hanya dapat diambil jika peminjaman sudah disetujui.');
        }

        if (!$peminjaman->tanggal_peminjaman->isToday()) {
            return back()->with('error', 'Kunci hanya dapat diambil pada tanggal peminjaman.');
        }

        $request->validate([
            'foto_ambil' => 'required|image|mimes:jpg,jpeg,png,web|max:2048',
        ]);

        $path = $request->file('foto_ambil')->store('bukti-kunci/ambil', 'public');

        LogKunci::updateOrCreate(
            ['peminjaman_id' => $peminjaman->id],
            [
                'nomor_identitas_ktm' => auth()->user()->nim_nip,
                'nama_penitip' => auth()->user()->name,
                'status_kunci' => 'sedang_dipinjam',
                'waktu_diambil' => now(),
                'foto_ambil' => $path,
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
            'foto_kembali' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('foto_kembali')->store('bukti-kunci/kembali', 'public');

        LogKunci::updateOrCreate(
            ['peminjaman_id' => $peminjaman->id],
            [
                'nomor_identitas_ktm' => auth()->user()->nim_nip,
                'nama_penitip' => auth()->user()->name,
                'status_kunci' => 'sudah_dikembalikan',
                'waktu_dikembalikan' => now(),
                'catatan_kondisi' => $validated['catatan_kondisi'],
                'foto_kembali' => $path,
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
                'user_id' => auth()->id(),
                'lab_id' => $jadwal->lab_id,
                'tipe_peminjaman' => 'jadwal_tetap',
                'tanggal_peminjaman' => now()->toDateString(),
                'jam_mulai' => $jadwal->jam_mulai,
                'jam_selesai' => $jadwal->jam_selesai,
            ],
            [
                'mata_kuliah' => $jadwal->mata_kuliah,
                'keperluan'   => $jadwal->mata_kuliah,
                'status'      => $status,
            ]
        );
    }

    // ==================== HALAMAN AJUKAN PEMINJAMAN (mahasiswa/ajukan) ====================

    private function semesterMahasiswa($user): int
    {
        if (!$user->angkatan || !is_numeric($user->angkatan)) {
            return 1;
        }

        $selisihTahun = now()->year - (int) $user->angkatan;
        // Bulan Agustus-Desember = semester ganjil (1, 3, 5, 7); Jan-Jul = semester genap (2, 4, 6)
        $semester = now()->month >= 8 ? ($selisihTahun * 2) + 1 : ($selisihTahun * 2);

        return max(1, min(7, $semester));
    }

    public function ajukan()
    {
        $labs = Lab::all();
        $semesterDefault = $this->semesterMahasiswa(auth()->user());
        $mataKuliahPerSemester = config('akademik.mata_kuliah');

        return view('mahasiswa.ajukan', compact('labs', 'semesterDefault', 'mataKuliahPerSemester'));
    }

    public function storeAjukan(Request $request)
    {
        $hariIni = now()->toDateString();
        $batasMaksimal = now()->addDays(7)->toDateString();
        $semuaMataKuliah = array_merge(['Lainnya / Non-Mata Kuliah'], ...array_values(config('akademik.mata_kuliah')));

        $validated = $request->validate([
            'lab_id' => 'required|exists:labs,id',
            'mata_kuliah' => ['required', Rule::in($semuaMataKuliah)],
            'tanggal_peminjaman' => [
                'required',
                'date',
                "after_or_equal:{$hariIni}",
                "before_or_equal:{$batasMaksimal}",
            ],
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'keperluan' => 'required|string|max:200',
        ], [
            'tanggal_peminjaman.after_or_equal' => 'Tanggal peminjaman tidak boleh sebelum hari ini.',
            'tanggal_peminjaman.before_or_equal' => 'Tanggal peminjaman maksimal 7 hari ke depan.',
        ]);

        $jumlahPengajuan24Jam = Peminjaman::where('user_id', auth()->id())
            ->where('tipe_peminjaman', 'non_jadwal')
            ->where('created_at', '>=', now()->subHours(24))
            ->count();

        if ($jumlahPengajuan24Jam >= 2) {
            return back()->withErrors([
                'lab_id' => 'Anda sudah mencapai batas maksimal 2 kali pengajuan dalam 24 jam terakhir.',
            ])->withInput();
        }

        $jumlahAktifNonJadwal = Peminjaman::where('user_id', auth()->id())
            ->where('tipe_peminjaman', 'non_jadwal')
            ->whereIn('status', ['pending', 'disetujui'])
            ->count();

        if ($jumlahAktifNonJadwal >= 2) {
            return back()->withErrors([
                'lab_id' => 'Anda sudah memiliki 2 pengajuan aktif. Selesaikan atau batalkan pengajuan sebelumnya terlebih dahulu.',
            ])->withInput();
        }

        $lab = Lab::findOrFail($validated['lab_id']);
        if ($lab->status === LabStatus::Maintenance) {
            return back()->withErrors(['lab_id' => 'Laboratorium ini sedang dalam masa maintenance dan tidak bisa dipinjam.'])->withInput();
        }

        $hariPengajuan = $this->hariDariTanggal(Carbon::parse($validated['tanggal_peminjaman']));
        $jamMulai = Carbon::parse($validated['jam_mulai'])->format('H:i:s');
        $jamSelesai = Carbon::parse($validated['jam_selesai'])->format('H:i:s');

        $jadwalBentrokList = JadwalTetap::where('lab_id', $validated['lab_id'])
            ->where('hari', $hariPengajuan)
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->get();

        foreach ($jadwalBentrokList as $jadwalBentrok) {
            $sudahDibatalkan = Peminjaman::where('lab_id', $validated['lab_id'])
                ->where('tipe_peminjaman', 'jadwal_tetap')
                ->whereDate('tanggal_peminjaman', $validated['tanggal_peminjaman'])
                ->where('jam_mulai', $jadwalBentrok->jam_mulai)
                ->where('jam_selesai', $jadwalBentrok->jam_selesai)
                ->where('status', 'dibatalkan')
                ->exists();

            if (!$sudahDibatalkan) {
                $rentang = substr($jadwalBentrok->jam_mulai, 0, 5) . '-' . substr($jadwalBentrok->jam_selesai, 0, 5);
                return back()->withErrors([
                    'jam_mulai' => "Lab ini sedang terjadwal pada jam {$rentang} dan tidak dapat dipinjam.",
                ])->withInput();
            }
        }

        $peminjamanBentrok = Peminjaman::where('lab_id', $validated['lab_id'])
            ->whereDate('tanggal_peminjaman', $validated['tanggal_peminjaman'])
            ->whereIn('status', ['pending', 'disetujui'])
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->first();

        if ($peminjamanBentrok) {
            $rentang = substr($peminjamanBentrok->jam_mulai, 0, 5) . '-' . substr($peminjamanBentrok->jam_selesai, 0, 5);
            return back()->withErrors([
                'jam_mulai' => "Lab ini sudah memiliki pengajuan pada jam {$rentang} dan tidak dapat diajukan.",
            ])->withInput();
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'lab_id' => $validated['lab_id'],
            'tipe_peminjaman' => 'non_jadwal',
            'tanggal_peminjaman' => $validated['tanggal_peminjaman'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'mata_kuliah' => $validated['mata_kuliah'],
            'keperluan' => $validated['keperluan'],
        ]);

        return redirect()->route('mahasiswa.beranda');
    }

    // ==================== HALAMAN RIWAYAT (mahasiswa/riwayat) ====================

    public function riwayat(Request $request)
    {
        $status = $request->query('status');
        $statusList = ['selesai', 'ditolak', 'dibatalkan'];

        $all = Peminjaman::with(['lab', 'verifikator', 'logKunci'])
            ->where('user_id', auth()->id())
            ->whereIn('status', $statusList)
            ->orderByDesc('tanggal_peminjaman')
            ->orderByDesc('jam_mulai')
            ->get();

        $counts = [
            'semua' => $all->count(),
            'selesai' => $all->where('status', 'selesai')->count(),
            'ditolak' => $all->where('status', 'ditolak')->count(),
            'dibatalkan' => $all->where('status', 'dibatalkan')->count(),
        ];

        $riwayats = in_array($status, $statusList) ? $all->where('status', $status) : $all;

        return view('mahasiswa.riwayat', compact('riwayats', 'status', 'counts'));
    }


    // ==================== HALAMAN STATUS LAB (mahasiswa/status-lab) ====================

    public function statusLab()
    {
        $labs = Lab::orderBy('kode_lab')->get();

        $hariIni = $this->hariIni();
        $tanggalIni = now()->toDateString();

        $peminjamanJadwalHariIni = Peminjaman::where('tipe_peminjaman', 'jadwal_tetap')
            ->whereDate('tanggal_peminjaman', $tanggalIni)
            ->get();

        $semuaJadwalHariIni = JadwalTetap::where('hari', $hariIni)->get();
        $jamSekarang = now()->format('H:i:s');
        $labTerjadwal = [];

        foreach ($semuaJadwalHariIni as $jadwal) {
            $sedangBerlangsung =
                $jadwal->jam_mulai <= $jamSekarang &&
                $jadwal->jam_selesai > $jamSekarang;

            if (!$sedangBerlangsung) {
                continue;
            }

            $dibatalkan = $peminjamanJadwalHariIni
                ->where('lab_id', $jadwal->lab_id)
                ->where('jam_mulai', $jadwal->jam_mulai)
                ->where('jam_selesai', $jadwal->jam_selesai)
                ->where('status', 'dibatalkan')
                ->isNotEmpty();

            if (!$dibatalkan) {
                $kelas = trim(($jadwal->kelas_prodi ?? '') . ' ' . ($jadwal->angkatan ?? ''));
                $labTerjadwal[$jadwal->lab_id] = [
                    'kelas' => $kelas !== '' ? $kelas : '-',
                    'jam' => substr($jadwal->jam_mulai, 0, 5) . '-' . substr($jadwal->jam_selesai, 0, 5),
                ];
            }
        }

        return view('mahasiswa.status-lab', compact('labs', 'labTerjadwal'));

    }

    // ==================== HALAMAN NOTIFIKASI (mahasiswa/notifikasi) ====================

    public function notifikasi()
    {

        $notifikasi = Peminjaman::with(['lab:id,nama_lab', 'verifikator:id,name'])
            ->where('user_id', auth()->id())
            ->whereIn('status', ['disetujui', 'ditolak', 'selesai'])
            ->latest('updated_at')
            ->limit(20)
            ->get();
        return view('mahasiswa.notifikasi', compact('notifikasi'));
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
            'name' => 'required|string|max:100',
            'kelas_jurusan' => ['required', Rule::in(config('akademik.kelas'))],
            'angkatan' => ['required', Rule::in(config('akademik.angkatan'))],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'no_wa' => 'required|numeric|digits_between:10,15',
        ]);

        $user->update($validated);

        return back()->with('success', 'Informasi akun berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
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
