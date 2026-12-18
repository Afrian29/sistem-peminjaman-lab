<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use App\Enums\LabStatus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Services\LabAvailabilityService;

class AslabController extends Controller
{
    public function pengajuan()
    {
        $pengajuans = Peminjaman::with(['user', 'lab'])
            ->where('status', 'pending')
            ->orderBy('tanggal_peminjaman', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get();
        return view('aslab.pengajuan', compact('pengajuans'));
        // return view('aslab.pengajuan');
    }

    public function setujui(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah pernah diproses.');
        }

        if ($peminjaman->lab->status === LabStatus::Maintenance) {
            return back()->with('error', 'Laboratorium sedang maintenance. Pengajuan tidak dapat disetujui sampai status lab kembali Tersedia.');
        }

        $validated = $request->validate([
            'catatan_aslab' => 'nullable|string|max:500',
        ]);

        // Penjaga terakhir: satu kelas dan angkatan hanya dapat memakai satu
        // lab pada waktu yang sama. Yang pertama disetujui menang.
        $bentrokKelas = app(LabAvailabilityService::class)->bentrokKelas(
            $peminjaman->user->kelas_jurusan,
            $peminjaman->user->angkatan,
            $peminjaman->tanggal_peminjaman->toDateString(),
            $peminjaman->jam_mulai,
            $peminjaman->jam_selesai,
            ['disetujui'],
            $peminjaman->id,
        );

        if ($bentrokKelas) {
            return back()->with('error', 'Pengajuan tidak dapat disetujui. ' . $bentrokKelas);
        }

        $peminjaman->update([
            'status' => 'disetujui',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'catatan_aslab' => $validated['catatan_aslab'] ?? null,
        ]);
        return back()->with('success', 'Pengajuan peminjaman berhasil disetujui.');
    }
    public function tolak(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah pernah diproses.');
        }
        $validated = $request->validate([
            'catatan_aslab' => 'required|string|max:500',
        ], [
            'catatan_aslab.required' => 'Alasan penolakan wajib diisi.',
        ]);
        $peminjaman->update([
            'status' => 'ditolak',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'catatan_aslab' => $validated['catatan_aslab'],
        ]);
        return back()->with('success', 'Pengajuan peminjaman telah ditolak.');
    }

    public function statuslab()
    {
        return view('aslab.status-lab');
    }

    public function jadwaltetap()
    {
        return view('aslab.jadwal-tetap');
    }

    public function riwayatPeminjaman(Request $request)
    {
        $status = $request->query('status');
        $statusList = ['disetujui', 'ditolak', 'selesai', 'dibatalkan'];
        $all = Peminjaman::with(['user', 'lab', 'labAlternatif', 'verifikator', 'logKunci'])
            ->whereIn('status', $statusList)
            ->orderByDesc('tanggal_peminjaman')
            ->orderByDesc('jam_mulai')
            ->get();
        $counts = [
            'semua' => $all->count(),
            'disetujui' => $all->where('status', 'disetujui')->count(),
            'ditolak' => $all->where('status', 'ditolak')->count(),
            'selesai' => $all->where('status', 'selesai')->count(),
            'dibatalkan' => $all->where('status', 'dibatalkan')->count(),
        ];
        $riwayats = in_array($status, $statusList)
            ? $all->where('status', $status)
            : $all;
        return view('aslab.rekap-peminjaman', compact('riwayats', 'status', 'counts'));
    }

    public function lab()
    {
        return view('aslab.lab');
    }
    public function akun()
    {
        $user = auth()->user();
        return view('aslab.akun', compact('user'));
    }
    public function updateProfil(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'no_wa' => 'nullable|string|max:20',
            'kelas_jurusan' => 'nullable|string|max:100',
        ]);
        $user->update($validated);
        return back()->with('success', 'Profil berhasil diperbarui.');
    }
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);
        $user = auth()->user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }
        // Di model User sudah ada cast 'password' => 'hashed', jadi otomatis ter-hash
        $user->update([
            'password' => $request->password,
        ]);
        return back()->with('success', 'Password berhasil diubah.');
    }

    //Logic menampilkan user yang terdaftar (belum dihapus)
    public function daftarAkun()
    {
        $akun = User::select('*')->get();
        $akundeleted = User::onlyTrashed()->get();
        return view('aslab.daftar-akun', compact('akun', 'akundeleted'));
    }
    public function updateDaftarAkun(Request $request, $nim_nip)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'kelas_jurusan' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:20',
        ]);

        $user = User::where('nim_nip', $nim_nip)->firstOrFail();

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'kelas_jurusan' => $request->kelas_jurusan,
            'no_wa' => $request->whatsapp,
        ]);

        // Update roles (pivot table)
        $selectedRoles = $request->input('roles', []);
        foreach (['Asisten Lab', 'Ketua Tingkat'] as $roleName) {
            $role = Role::where('nama_role', $roleName)->first();
            if ($role !== null) {
                if (in_array($roleName, $selectedRoles)) {
                    $user->roles()->syncWithoutDetaching([$role->id]);
                } else {
                    $user->roles()->detach($role->id);
                }
            }
        }
        return redirect()->route('aslab.daftar-akun')->with('success', 'Data akun berhasil diperbarui.');
    }

    public function destroyDaftarAkun($nim_nip)
    {
        $user = User::where('nim_nip', $nim_nip)->firstOrFail();

        if ($user->id === auth()->id()) {
            return redirect()->route('aslab.daftar-akun')->with('error', 'Tidak bisa menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()->route('aslab.daftar-akun')->with('success', "Akun {$user->name} berhasil dihapus.");
    }
}
