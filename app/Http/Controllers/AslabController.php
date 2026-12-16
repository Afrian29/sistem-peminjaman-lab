<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use App\Enums\LabStatus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class AslabController extends Controller
{
    public function pengajuan(){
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
        $peminjaman->update([
            'status'        => 'disetujui',
            'verified_by'   => auth()->id(),
            'verified_at'   => now(),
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
            'status'        => 'ditolak',
            'verified_by'   => auth()->id(),
            'verified_at'   => now(),
            'catatan_aslab' => $validated['catatan_aslab'],
        ]);
        return back()->with('success', 'Pengajuan peminjaman telah ditolak.');
    }

    public function statuslab(){
        return view('aslab.status-lab');
    }

    public function jadwaltetap(){
        return view('aslab.jadwal-tetap');
    }

    public function riwayatPeminjaman(Request $request)
    {
        // hitung jumlah per status
        $counts = [
            'semua'     => Peminjaman::whereIn('status', ['disetujui', 'ditolak'])->count(),
            'disetujui' => Peminjaman::where('status', 'disetujui')->count(),
            'ditolak'   => Peminjaman::where('status', 'ditolak')->count(),
            'selesai'   => Peminjaman::where('status', 'selesai')->count(),
        ];

        // filter berdasarkan status
        $status = $request->status;
        $query = Peminjaman::with(['user', 'lab', 'labAlternatif', 'verifikator','logKunci'])
            ->whereIn('status', ['disetujui', 'ditolak', 'selesai'])
            ->orderBy('tanggal_peminjaman', 'desc')
            ->orderBy('jam_mulai', 'desc');

        if ($status === 'disetujui') {
            $query->where('status', 'disetujui');
        } elseif ($status === 'ditolak') {
            $query->where('status', 'ditolak');
        } elseif ($status === 'selesai') {
            $query->where('status', 'selesai');
        }

        $riwayats = $query->get();

        return view('aslab.rekap-peminjaman', compact('riwayats', 'status', 'counts'));
    }

    public function lab(){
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
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'no_wa'         => 'nullable|string|max:20',
            'kelas_jurusan' => 'nullable|string|max:100',
        ]);
        $user->update($validated);
        return back()->with('success', 'Profil berhasil diperbarui.');
    }
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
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
}
