<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\JadwalTetap;
use App\Models\Lab;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\JadwalTetapImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class JadwalTetapController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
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

        $dosenConfig = collect(config('akademik.dosen_infor', []))->flatten();
        $dosenDb = JadwalTetap::select('dosen_pengampu')
            ->whereNotNull('dosen_pengampu')
            ->distinct()
            ->pluck('dosen_pengampu');
        $daftarDosen = $dosenConfig
            ->merge($dosenDb)
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $labId = $request->query('lab_id');
        $hari = $request->query('hari');
        $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $labs = Lab::select('id', 'kode_lab', 'nama_lab')->orderBy('nama_lab')->get();
        $jadwal = JadwalTetap::with('lab')
            ->when($labId, fn($q) => $q->where('lab_id', $labId))
            ->when($hari, fn($q) => $q->where('hari', $hari))
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('jam_mulai')
            ->get();
        return view('aslab.jadwal-tetap', compact('jadwal', 'labs', 'labId', 'hari', 'daftarHari', 'daftarMatkul', 'daftarDosen'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        $import = new JadwalTetapImport;

        DB::transaction(function () use ($request, $import) {
            if ($request->boolean('replace_all')) {
                JadwalTetap::query()->delete();
            }
            Excel::import($import, $request->file('file'));
        });

        $pesan = "{$import->berhasil} jadwal berhasil ditambahkan.";
        if ($import->dilewati > 0) {
            $pesan .= " {$import->dilewati} jadwal ditolak karena bertabrakan.";
        }

        return redirect()->back()->with('success', $pesan);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }
    // after_or_equal:07:00|before_or_equal:18:00'
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'lab_id' => 'required|exists:labs,id',
            'hari' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            // tes tanpa batas waktu
            'jam_mulai' => 'required|date_format:H:i|after_or_equal:06:00|before_or_equal:18:00',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai|before_or_equal:18:00',
            // 'jam_mulai'   => 'required|date_format:H:i',
            // 'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',    
            'mata_kuliah' => 'required|string',
            'dosen_pengampu' => 'required|string',
            'kelas_prodi' => ['required', Rule::in(config('akademik.kelas'))],
            'angkatan' => ['required', Rule::in(config('akademik.angkatan'))],
        ], [
            'jam_mulai.after_or_equal' => 'Jam mulai minimal pukul 07:00.',
            'jam_mulai.before_or_equal' => 'Jam mulai harus sebelum pukul 18:00.',
            'jam_selesai.after' => 'Jam selesai harus lebih dari jam mulai, bego!.',
            'jam_selesai.before_or_equal' => 'Jam selesai maksimal pukul 18:00.',
        ]);

        $bentrok = JadwalTetap::where('lab_id', $request->lab_id)
            ->where('hari', $request->hari)
            ->where('jam_mulai', '<', $request->jam_selesai)
            ->where('jam_selesai', '>', $request->jam_mulai)
            ->exists();

        if ($bentrok) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jadwal Tabrakan! Sudah ada jadwal di lab, hari, dan jam tersebut.');
        }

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
            'lab_id' => 'required|exists:labs,id',
            'hari' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'mata_kuliah' => 'required|string',
            'dosen_pengampu' => 'required|string',
            'kelas_prodi' => ['required', Rule::in(config('akademik.kelas'))],
            'angkatan' => ['required', Rule::in(config('akademik.angkatan'))],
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
