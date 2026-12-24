<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\JadwalTetap;
use App\Models\LogKunci;
use App\Enums\LabStatus;
use App\Services\LabAvailabilityService;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    private const MENIT_AMBIL_KUNCI_SEBELUM_JADWAL_TETAP = 0;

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


    private function batasJamMulai(): ?string
    {
        $batas = now()->addMinute();


        return $batas->isToday() ? $batas->format('H:i') : null;
    }

    private function menitAmbilKunciSebelumJadwalTetap(): int
    {
        return max(0, self::MENIT_AMBIL_KUNCI_SEBELUM_JADWAL_TETAP);
    }

    // ==================== HALAMAN BERANDA (mahasiswa/beranda) ====================

    public function beranda()
    {
        $mahasiswa = auth()->user();
        $hariIni = $this->hariIni();
        $hariBesok = $this->hariDariTanggal(now()->addDay());
        $tanggalIni = now()->toDateString();
        $tanggalBesok = now()->addDay()->toDateString();

        $labs = Lab::with([
            'peminjamans' => function ($query) {
                $query->whereDate('tanggal_peminjaman', today())
                    ->whereIn('status', ['pending', 'disetujui'])
                    ->orderBy('jam_mulai');
            },
            'peminjamans.user',
            'jadwalTetaps' => function ($query) use ($hariIni) {
                $query->where('hari', $hariIni)
                    ->orderBy('jam_mulai');
            },
        ])->get();
        $peminjamanAktifs = Peminjaman::with(['lab', 'logKunci'])
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'disetujui'])
            ->orderBy('tanggal_peminjaman')
            ->orderBy('jam_mulai')
            ->get();

        $jadwalTetapKelas = JadwalTetap::with('lab')
            ->whereIn('hari', [$hariIni, $hariBesok])
            ->where('kelas_prodi', $mahasiswa->kelas_jurusan)
            ->where('angkatan', $mahasiswa->angkatan)
            ->orderBy('jam_mulai')
            ->get();
        $jadwalHariIni = $jadwalTetapKelas->where('hari', $hariIni)->values();
        $jadwalBesok = $jadwalTetapKelas->where('hari', $hariBesok)->values();

        $peminjamanJadwal = Peminjaman::where('tipe_peminjaman', 'jadwal_tetap')
            ->whereIn('tanggal_peminjaman', [$tanggalIni, $tanggalBesok])
            ->get();

        $statusJadwalSaya = [];
        foreach ($jadwalTetapKelas as $jadwal) {
            $tanggalJadwal = $jadwal->hari === $hariIni ? $tanggalIni : $tanggalBesok;
            $peminjamanTanggalIni = $peminjamanJadwal->filter(
                fn($p) => substr((string) $p->tanggal_peminjaman, 0, 10) === $tanggalJadwal
            );
            $match = $peminjamanTanggalIni
                ->where('user_id', $mahasiswa->id)
                ->where('lab_id', $jadwal->lab_id)
                ->where('jam_mulai', $jadwal->jam_mulai)
                ->where('jam_selesai', $jadwal->jam_selesai)
                ->first();
            $statusJadwalSaya[$jadwal->id] = $match?->status;
        }

        // Slot yang sudah dikonfirmasi keting, agar teman sekelas tahu
        // jadwalnya sudah dikonfirmasi walaupun barisnya atas nama keting.
        $slotSudahDikonfirmasi = $peminjamanJadwal
            ->where('status', 'disetujui')
            ->map(fn($p) => substr((string) $p->tanggal_peminjaman, 0, 10) . '|' . $p->lab_id . '|' . $p->jam_mulai . '|' . $p->jam_selesai)
            ->all();

        $jamSekarang = now()->format('H:i:s');
        $availability = app(LabAvailabilityService::class);
        $labTerjadwal = $availability->terjadwal();
        $labDipinjam = $availability->dipinjam();

        // Slot yang sudah dibatalkan tidak ditawarkan lagi untuk dikonfirmasi.
        // Kuncinya memakai tanggal, agar pembatalan hari ini tidak ikut
        // menyembunyikan slot yang sama pada jadwal besok, dan sebaliknya.
        $slotDibatalkan = $peminjamanJadwal
            ->where('status', 'dibatalkan')
            ->map(fn($p) => substr((string) $p->tanggal_peminjaman, 0, 10) . '|' . $p->lab_id . '|' . $p->jam_mulai . '|' . $p->jam_selesai)
            ->all();

        $belumDibatalkan = fn($jadwal, string $tanggal) => !in_array(
            $tanggal . '|' . $jadwal->lab_id . '|' . $jadwal->jam_mulai . '|' . $jadwal->jam_selesai,
            $slotDibatalkan,
            true
        );

        // Jadwal hari ini tetap ditampilkan selama jamnya berjalan, agar
        // tidak hilang tiba-tiba saat jam mulai tiba. Tombol konfirmasinya
        // yang dinonaktifkan di Blade mulai jam mulai, dan server tetap
        // menolak konfirmasi setelah jam mulai.
        $jadwalHariIni = $jadwalHariIni->filter(
            fn($jadwal) => ($statusJadwalSaya[$jadwal->id] ?? null) === null
                && $jadwal->jam_selesai > $jamSekarang
                && $belumDibatalkan($jadwal, $tanggalIni)
        )->values();

        // Jadwal besok boleh dikonfirmasi sejak hari ini, jadi tidak ada
        // saringan jam sekarang untuk kelompok ini.
        $jadwalBesok = $jadwalBesok->filter(
            fn($jadwal) => ($statusJadwalSaya[$jadwal->id] ?? null) === null
                && $belumDibatalkan($jadwal, $tanggalBesok)
        )->values();

        $menitAmbilKunciSebelumJadwalTetap = $this->menitAmbilKunciSebelumJadwalTetap();

        return view('mahasiswa.beranda', compact(
            'mahasiswa',
            'labs',
            'peminjamanAktifs',
            'jadwalHariIni',
            'jadwalBesok',
            'slotSudahDikonfirmasi',
            'labTerjadwal',
            'labDipinjam',
            'menitAmbilKunciSebelumJadwalTetap',
            'slotDibatalkan',
            'tanggalIni'
        ));
    }

    public function konfirmasiJadwal(JadwalTetap $jadwal)
    {
        abort_unless(auth()->user()->hasRole('Ketua Tingkat'), 403, 'Hanya Ketua Tingkat yang dapat mengonfirmasi jadwal.');
        $tanggalJadwal = $this->pastikanJadwalMilikMahasiswa($jadwal);

        if ($jadwal->lab->status === LabStatus::Maintenance) {
            return back()->with('error', 'Laboratorium sedang dalam masa maintenance dan tidak bisa dikonfirmasi.');
        }

        // Konfirmasi tutup tepat saat jam mulai tiba. Jadwal besok yang
        // dikonfirmasi sejak hari ini selalu lolos pemeriksaan ini karena
        // tanggalnya masih di masa depan.
        if (Carbon::parse($tanggalJadwal . ' ' . $jadwal->jam_mulai)->lte(now())) {
            return back()->with('error', 'Jadwal ini sudah mulai dan tidak dapat dikonfirmasi lagi.');
        }

        // Tolak konfirmasi jika slot jadwal sudah dibatalkan
        $sudahDibatalkan = Peminjaman::where('lab_id', $jadwal->lab_id)
            ->where('tipe_peminjaman', 'jadwal_tetap')
            ->whereDate('tanggal_peminjaman', $tanggalJadwal)
            ->where('jam_mulai', $jadwal->jam_mulai)
            ->where('jam_selesai', $jadwal->jam_selesai)
            ->where('status', 'dibatalkan')
            ->exists();

        if ($sudahDibatalkan) {
            return back()->with('error', 'Jadwal ini sudah dibatalkan untuk kelas Anda pada tanggal tersebut.');
        }

        // Jadwal tetap melibatkan seluruh kelas, tetapi peminjaman non-jadwal
        // terikat ke pengajunya. Jadi yang menghalangi konfirmasi hanya
        // peminjaman disetujui milik keting sendiri, karena keting yang harus
        // mengonfirmasi dan mengambil kunci. Peminjaman mahasiswa sekelas
        // lain tidak menghalangi kelasnya, dan yang masih pending juga tidak.
        $bentrokKelas = app(LabAvailabilityService::class)->bentrokKelas(
            $jadwal->kelas_prodi,
            $jadwal->angkatan,
            $tanggalJadwal,
            $jadwal->jam_mulai,
            $jadwal->jam_selesai,
            ['disetujui'],
            null,
            $jadwal,
            auth()->id(),
        );

        if ($bentrokKelas) {
            return back()->with('error', $bentrokKelas . ' Batalkan peminjaman tersebut terlebih dahulu, atau batalkan jadwal tetap ini.');
        }

        $this->simpanStatusJadwal($jadwal, 'disetujui', $tanggalJadwal);

        return redirect()->route('mahasiswa.beranda');
    }

    public function batalkanJadwal(JadwalTetap $jadwal)
    {
        abort_unless(auth()->user()->hasRole('Ketua Tingkat'), 403, 'Hanya Ketua Tingkat yang dapat membatalkan jadwal.');

        $tanggalJadwal = $this->pastikanJadwalMilikMahasiswa($jadwal);

        // Cek baris milik mahasiswa yang menekan tombol
        $barisSaya = Peminjaman::with('logKunci')
            ->where('user_id', auth()->id())
            ->where('lab_id', $jadwal->lab_id)
            ->where('tipe_peminjaman', 'jadwal_tetap')
            ->whereDate('tanggal_peminjaman', $tanggalJadwal)
            ->where('jam_mulai', $jadwal->jam_mulai)
            ->where('jam_selesai', $jadwal->jam_selesai)
            ->first();

        // Wajib kembalikan kunci dulu jika masih dipegang mahasiswa ini
        if ($barisSaya?->logKunci?->status_kunci === 'sedang_dipinjam') {
            return back()->with('error', 'Kunci sedang Anda bawa. Kembalikan kunci terlebih dahulu sebelum membatalkan jadwal.');
        }

        if ($barisSaya?->status === 'selesai') {
            return back()->with('error', 'Peminjaman Anda pada jadwal ini sudah selesai dan tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($jadwal, $tanggalJadwal) {
            // Batalkan seluruh konfirmasi pada slot ini kecuali yang kuncinya masih dipinjam
            Peminjaman::where('lab_id', $jadwal->lab_id)
                ->where('tipe_peminjaman', 'jadwal_tetap')
                ->whereDate('tanggal_peminjaman', $tanggalJadwal)
                ->where('jam_mulai', $jadwal->jam_mulai)
                ->where('jam_selesai', $jadwal->jam_selesai)
                ->whereIn('status', ['pending', 'disetujui'])
                ->whereDoesntHave('logKunci', fn($q) => $q->where('status_kunci', 'sedang_dipinjam'))
                ->update(['status' => 'dibatalkan']);

            // Catat penanda batal untuk mahasiswa yang menekan tombol
            $this->simpanStatusJadwal($jadwal, 'dibatalkan', $tanggalJadwal);
        });

        $masihAdaKunciDiLuar = Peminjaman::where('lab_id', $jadwal->lab_id)
            ->where('tipe_peminjaman', 'jadwal_tetap')
            ->whereDate('tanggal_peminjaman', $tanggalJadwal)
            ->where('jam_mulai', $jadwal->jam_mulai)
            ->where('jam_selesai', $jadwal->jam_selesai)
            ->whereHas('logKunci', fn($q) => $q->where('status_kunci', 'sedang_dipinjam'))
            ->exists();

        $pesan = $masihAdaKunciDiLuar
            ? 'Jadwal dibatalkan untuk seluruh kelas. Lab masih dipinjam karena ada kunci yang belum dikembalikan.'
            : 'Jadwal dibatalkan. Slot ini sekarang dapat diajukan sebagai peminjaman non-jadwal.';

        return redirect()->route('mahasiswa.beranda')->with('success', $pesan);
    }

    public function batalkanPeminjaman(Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== auth()->id()) {
            abort(403);
        }

        // Pembatalan jadwal tetap hanya wewenang ketua tingkat.
        if ($peminjaman->tipe_peminjaman === 'jadwal_tetap' && !auth()->user()->hasRole('Ketua Tingkat')) {
            abort(403, 'Hanya ketua tingkat yang dapat membatalkan jadwal tetap.');
        }

        // Cek kunci & ubah status dalam transaksi dengan row lock
        $hasil = DB::transaction(function () use ($peminjaman) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)->lockForUpdate()->firstOrFail();

            if ($peminjaman->logKunci()->where('status_kunci', 'sedang_dipinjam')->exists()) {
                return 'kunci';
            }

            if (!in_array($peminjaman->status, ['pending', 'disetujui'], true)) {
                return 'status';
            }

            // Untuk jadwal tetap, batalkan seluruh slot kecuali yang kuncinya masih dipinjam
            if ($peminjaman->tipe_peminjaman === 'jadwal_tetap') {
                Peminjaman::where('lab_id', $peminjaman->lab_id)
                    ->where('tipe_peminjaman', 'jadwal_tetap')
                    ->whereDate('tanggal_peminjaman', $peminjaman->tanggal_peminjaman->toDateString())
                    ->where('jam_mulai', $peminjaman->jam_mulai)
                    ->where('jam_selesai', $peminjaman->jam_selesai)
                    ->whereKeyNot($peminjaman->id)
                    ->whereIn('status', ['pending', 'disetujui'])
                    ->whereDoesntHave('logKunci', fn($q) => $q->where('status_kunci', 'sedang_dipinjam'))
                    ->update(['status' => 'dibatalkan']);
            }

            $peminjaman->update(['status' => 'dibatalkan']);

            return 'ok';
        });

        if ($hasil === 'kunci') {
            return back()->with('error', 'Kunci sedang Anda bawa. Peminjaman tidak dapat dibatalkan — kembalikan kunci terlebih dahulu.');
        }

        if ($hasil === 'status') {
            return back()->with('error', 'Peminjaman ini sudah tidak dapat dibatalkan.');
        }

        if ($peminjaman->tipe_peminjaman === 'jadwal_tetap') {
            $masihAdaKunciDiLuar = Peminjaman::where('lab_id', $peminjaman->lab_id)
                ->where('tipe_peminjaman', 'jadwal_tetap')
                ->whereDate('tanggal_peminjaman', $peminjaman->tanggal_peminjaman->toDateString())
                ->where('jam_mulai', $peminjaman->jam_mulai)
                ->where('jam_selesai', $peminjaman->jam_selesai)
                ->whereHas('logKunci', fn($q) => $q->where('status_kunci', 'sedang_dipinjam'))
                ->exists();

            $pesan = $masihAdaKunciDiLuar
                ? 'Jadwal dibatalkan untuk seluruh kelas. Lab masih dipinjam karena ada kunci yang belum dikembalikan.'
                : 'Jadwal dibatalkan untuk seluruh kelas. Slot ini sekarang dapat diajukan sebagai peminjaman non-jadwal.';
        } else {
            $pesan = 'Peminjaman berhasil dibatalkan.';
        }

        return redirect()->route('mahasiswa.beranda')->with('success', $pesan);
    }

    public function ambilKunci(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== auth()->id()) {
            abort(403);
        }

        if ($peminjaman->status !== 'disetujui') {
            return back()->with('error', 'Kunci hanya dapat diambil jika peminjaman sudah disetujui.');
        }

        if ($peminjaman->lab->status === LabStatus::Maintenance) {
            return back()->with('error', 'Laboratorium sedang dalam masa maintenance. Kunci tidak dapat diambil sampai status lab kembali Tersedia.');
        }

        if (!$peminjaman->tanggal_peminjaman->isToday()) {
            return back()->with('error', 'Kunci hanya dapat diambil pada tanggal peminjaman.');
        }

        $waktuMulai = Carbon::parse($peminjaman->tanggal_peminjaman->toDateString() . ' ' . $peminjaman->jam_mulai);
        if ($peminjaman->tipe_peminjaman === 'jadwal_tetap') {
            $waktuMulai->subMinutes($this->menitAmbilKunciSebelumJadwalTetap());
        }
        if (now()->lt($waktuMulai)) {
            return back()->with('error', 'Kunci belum dapat diambil sebelum waktu peminjaman dimulai.');
        }

        if (Carbon::parse($peminjaman->jam_selesai)->lte(now())) {
            return back()->with('error', 'Waktu peminjaman sudah berakhir. Kunci tidak dapat diambil lagi.');
        }

        $request->validate([
            'foto_ambil' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Cek ulang status & catat ambil kunci dalam transaksi
        $hasil = DB::transaction(function () use ($request, $peminjaman) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)->lockForUpdate()->firstOrFail();

            if ($peminjaman->status !== 'disetujui') {
                return 'status';
            }

            if ($peminjaman->logKunci()->where('status_kunci', 'sedang_dipinjam')->exists()) {
                return 'sudah';
            }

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

            return 'ok';
        });

        if ($hasil === 'status') {
            return back()->with('error', 'Kunci hanya dapat diambil jika peminjaman sudah disetujui.');
        }

        if ($hasil === 'sudah') {
            return back()->with('error', 'Kunci untuk peminjaman ini sudah diambil.');
        }

        return redirect()->route('mahasiswa.beranda')->with('success', 'Pengambilan kunci berhasil dicatat.');
    }

    public function kembalikanKunci(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'catatan_kondisi' => 'nullable|string|max:500',
            'foto_kembali' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $hasil = DB::transaction(function () use ($request, $peminjaman, $validated) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)->lockForUpdate()->firstOrFail();

            $kunciDiLuar = $peminjaman->logKunci()->where('status_kunci', 'sedang_dipinjam')->exists();

            // Kunci yang masih tercatat di luar tetap harus bisa dikembalikan
            if ($peminjaman->status !== 'disetujui' && !$kunciDiLuar) {
                return 'status';
            }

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

            if ($peminjaman->status !== 'disetujui') {
                return 'ok_tanpa_status';
            }

            $peminjaman->update(['status' => 'selesai']);

            return 'ok';
        });

        if ($hasil === 'status') {
            return back()->with('error', 'Status peminjaman tidak valid untuk pengembalian kunci.');
        }

        if ($hasil === 'ok_tanpa_status') {
            return redirect()->route('mahasiswa.beranda')
                ->with('success', 'Kunci berhasil dikembalikan dan tercatat.');
        }

        return redirect()->route('mahasiswa.beranda')->with('success', 'Kunci berhasil dikembalikan. Peminjaman telah selesai.');
    }

    /**
     * Memastikan jadwal tetap milik kelas mahasiswa dan jatuh pada hari ini
     * atau besok, lalu mengembalikan tanggal jadwal tersebut. Jadwal besok
     * boleh dikonfirmasi sejak hari ini, sehingga tanggalnya besok.
     */
    private function pastikanJadwalMilikMahasiswa(JadwalTetap $jadwal): string
    {
        $mahasiswa = auth()->user();
        $tanggalJadwal = match ($jadwal->hari) {
            $this->hariIni() => now()->toDateString(),
            $this->hariDariTanggal(now()->addDay()) => now()->addDay()->toDateString(),
            default => null,
        };

        if (
            $jadwal->kelas_prodi !== $mahasiswa->kelas_jurusan ||
            $jadwal->angkatan !== $mahasiswa->angkatan ||
            $tanggalJadwal === null
        ) {
            abort(403, 'Jadwal tetap ini bukan milik kelas Anda hari ini atau besok.');
        }

        // Konfirmasi dan pembatalan jadwal tetap hanya wewenang ketua
        // tingkat, ditentukan lewat role Ketua Tingkat.
        if (!$mahasiswa->hasRole('Ketua Tingkat')) {
            abort(403, 'Hanya ketua tingkat yang dapat mengonfirmasi atau membatalkan jadwal tetap.');
        }

        return $tanggalJadwal;
    }

    private function simpanStatusJadwal(JadwalTetap $jadwal, string $status, string $tanggalJadwal): void
    {
        Peminjaman::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'lab_id' => $jadwal->lab_id,
                'tipe_peminjaman' => 'jadwal_tetap',
                'tanggal_peminjaman' => $tanggalJadwal,
                'jam_mulai' => $jadwal->jam_mulai,
                'jam_selesai' => $jadwal->jam_selesai,
            ],
            [
                'peminjaman' => $jadwal->mata_kuliah,
                'mata_kuliah' => $jadwal->mata_kuliah,
                'keperluan' => $jadwal->mata_kuliah,
                'status' => $status,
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
        $matkulConfig = collect(config('akademik.mata_kuliah', []))->flatten();
        $matkulDb = JadwalTetap::select('mata_kuliah')
            ->whereNotNull('mata_kuliah')
            ->distinct()
            ->pluck('mata_kuliah');
        $daftarMatkul = $matkulConfig
            ->merge($matkulDb)
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('mahasiswa.ajukan', compact('labs', 'daftarMatkul'));
    }

    public function storeAjukan(Request $request)
    {
        $hariIni = now()->toDateString();
        $batasMaksimal = now()->addDays(7)->toDateString();

        $validated = $request->validate([
            'lab_id' => 'required|exists:labs,id',
            'mata_kuliah' => 'required|string|max:200',
            'tanggal_peminjaman' => [
                'required',
                'date',
                "after_or_equal:{$hariIni}",
                "before_or_equal:{$batasMaksimal}",
            ],
            //untuk tes pengajuan peminjaman tanpa batas waktu
            'jam_mulai' => 'required|date_format:H:i|after_or_equal:06:00|before:18:00',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai|before_or_equal:18:00',
            // 'jam_mulai' => 'required|date_format:H:i',
            // 'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'keperluan' => 'required|string|max:200',
        ], [
            'tanggal_peminjaman.after_or_equal' => 'Tanggal peminjaman tidak boleh sebelum hari ini.',
            'tanggal_peminjaman.before_or_equal' => 'Tanggal peminjaman maksimal 7 hari ke depan.',
            'jam_mulai.after_or_equal' => 'Jam mulai minimal pukul 06:00.',
            'jam_mulai.before' => 'Jam mulai harus sebelum pukul 18:00.',
            'jam_selesai.after' => 'Jam selesai harus lebih dari jam mulai.',
            'jam_selesai.before_or_equal' => 'Jam selesai maksimal pukul 18:00.',
        ]);

        $mulaiPeminjaman = Carbon::parse($validated['tanggal_peminjaman'])
            ->setTimeFromTimeString($validated['jam_mulai']);

        $batasStr = $this->batasJamMulai();
        if (
            Carbon::parse($validated['tanggal_peminjaman'])->isToday()
            && ($batasStr === null || $mulaiPeminjaman->lt(Carbon::parse($batasStr)))
        ) {
            $pesan = $batasStr
                ? 'Jam mulai sudah terlewat. Untuk hari ini, pilih jam mulai setelah ' . $batasStr . '.'
                : 'Untuk hari ini sudah tidak ada jam yang bisa diajukan, silakan pilih tanggal lain.';
            return back()->withErrors([
                'jam_mulai' => $pesan,
            ])->withInput();
        }

        $jumlahPengajuan24Jam = Peminjaman::where('user_id', auth()->id())
            ->where('tipe_peminjaman', 'non_jadwal')
            ->where('created_at', '>=', now()->subHours(24))
            ->count();

        if ($jumlahPengajuan24Jam >= 10) {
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
            $barisSlot = Peminjaman::with('logKunci')
                ->where('lab_id', $validated['lab_id'])
                ->where('tipe_peminjaman', 'jadwal_tetap')
                ->whereDate('tanggal_peminjaman', $validated['tanggal_peminjaman'])
                ->where('jam_mulai', $jadwalBentrok->jam_mulai)
                ->where('jam_selesai', $jadwalBentrok->jam_selesai)
                ->get();

            $slotBebas = ($barisSlot->where('status', 'dibatalkan')->isNotEmpty()
                || $barisSlot->contains(fn($baris) => $baris->status === 'selesai'
                    || $baris->logKunci?->status_kunci === 'sudah_dikembalikan'))
                && $barisSlot->whereIn('status', ['pending', 'disetujui'])->isEmpty();

            if (!$slotBebas) {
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

        // Peminjaman non-jadwal terikat ke pengajunya, jadi bentrok peminjaman
        // hanya dihitung dari peminjaman mahasiswa itu sendiri. Jadwal tetap
        // tetap dihitung per kelas dan angkatan karena melibatkan seluruh
        // mahasiswa di kelas tersebut, termasuk pengaju ini.
        $bentrokKelas = app(LabAvailabilityService::class)->bentrokKelas(
            auth()->user()->kelas_jurusan,
            auth()->user()->angkatan,
            $validated['tanggal_peminjaman'],
            $jamMulai,
            $jamSelesai,
            ['pending', 'disetujui'],
            null,
            null,
            auth()->id(),
        );

        if ($bentrokKelas) {
            return back()->withErrors([
                'jam_mulai' => $bentrokKelas,
            ])->withInput();
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'lab_id' => $validated['lab_id'],
            'tipe_peminjaman' => 'non_jadwal',
            'tanggal_peminjaman' => $validated['tanggal_peminjaman'],
            // 'peminjaman' => $validated['mata_kuliah'],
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
        $availability = app(LabAvailabilityService::class);
        $labTerjadwal = $availability->terjadwal();
        $labDipinjam = $availability->dipinjam();

        return view('mahasiswa.status-lab', compact('labs', 'labTerjadwal', 'labDipinjam'));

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
