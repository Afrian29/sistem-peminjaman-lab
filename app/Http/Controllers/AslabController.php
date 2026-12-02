<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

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

    public function RiwayatPeminjaman(){
        return view('aslab.rekap-peminjaman');
    }

    public function akun(){
        return view('aslab.akun');
    }

    public function lab(){
        return view('aslab.lab');
    }
}
