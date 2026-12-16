<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\JadwalTetap;
use App\Models\Lab;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\JadwalTetapImport;

class JadwalTetapController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $daftarMatkul = JadwalTetap::select('mata_kuliah')
        ->whereNotNull('mata_kuliah')
        ->distinct()
        ->orderBy('mata_kuliah')
        ->pluck('mata_kuliah');
        
        $labs   = Lab::select('id', 'kode_lab', 'nama_lab')->get();
        $jadwal = JadwalTetap::with('lab')
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('jam_mulai')
            ->get();
        return view('aslab.jadwal-tetap', compact('jadwal', 'labs', 'daftarMatkul'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);
        Excel::import(new JadwalTetapImport, $request->file('file'));
        return redirect()->back()->with('success', 'Data jadwal tetap berhasil diimport!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $request->validate([
            'lab_id'         => 'required|exists:labs,id',
            'hari'           => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai'      => 'required',
            'jam_selesai'    => 'required|after:jam_mulai',
            'mata_kuliah'    => 'required|string',
            'dosen_pengampu' => 'required|string',
            'kelas_prodi'    => ['required', Rule::in(config('akademik.kelas'))],
            'angkatan'       => ['required', Rule::in(config('akademik.angkatan'))],
        ]);
        
        JadwalTetap::create($request->all());
        return redirect()->back()->with('success', 'Jadwal berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $jadwalTetap = JadwalTetap::findOrFail($id);
        $request->validate([
        'lab_id'         => 'required|exists:labs,id',
        'hari'           => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
        'jam_mulai'      => 'required',
        'jam_selesai'    => 'required|after:jam_mulai',
        'mata_kuliah'    => 'required|string',
        'dosen_pengampu' => 'required|string',
        'kelas_prodi'    => ['required', Rule::in(config('akademik.kelas'))],
        'angkatan'       => ['required', Rule::in(config('akademik.angkatan'))],
        ]);

        $jadwalTetap->update($request->all());
        return redirect()->back()->with('success', 'Jadwal berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JadwalTetap $jadwalTetap)
    {
        $jadwalTetap->delete();
        return redirect()->back()->with('success', 'Jadwal berhasil dihapus!');
    }
}
