<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Enums\LabStatus;
use App\Services\LabAvailabilityService;
use Illuminate\Http\Request;

class LabController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $labs = Lab::all();
        $availability = app(LabAvailabilityService::class);
        $statusLab = $availability->ringkasan();
        $jadwalTersisa = $availability->jadwalTersisa();

        if(session('active_role') === 'Admin'){
            return view('admin.statuslab', compact('labs', 'statusLab', 'jadwalTersisa'));
        } else if(session('active_role') === 'Asisten Lab'){
            return view('aslab.lab', compact('labs', 'statusLab', 'jadwalTersisa'));
        }else{
            return back()->with('error', 'delete unsuccessfully');
        }
    }

    public function toggle(Lab $lab)
    {
        if ($lab->status === LabStatus::Maintenance) {
            $lab->update(['status' => LabStatus::Tersedia]);

            return back()->with('success', 'Status lab dikembalikan menjadi Tersedia.');
        }

        $availability = app(LabAvailabilityService::class);
        $alasan = $availability->alasanTidakBisaMaintenance($lab);

        if ($alasan !== null) {
            return back()->with('error', $alasan);
        }

        $lab->update(['status' => LabStatus::Maintenance]);

        $sisa = $availability->jadwalTersisa()[$lab->id] ?? null;
        $pesan = 'Status lab diubah menjadi Maintenance.';
        if ($sisa !== null) {
            $pesan .= " {$sisa['jumlah']} jadwal hari ini ({$sisa['jam']}) tidak dapat dikonfirmasi sampai status lab dikembalikan menjadi Tersedia.";
        }

        return back()->with('success', $pesan);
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
        $validated = $request->validate([
            'kode_lab' => 'required|string|max:255',
            'nama_lab' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'lokasi' => 'required|string|max:255',
            'fasilitas' => 'nullable|array',
        ]);

        $validated['fasilitas'] = implode(', ', $request->fasilitas);

        Lab::create($validated);

        if(session('active_role') === 'Admin'){
            return redirect()->route('admin.lab.index')->with('success', 'Lab berhasil ditambahkan.');
        }else if(session('active_role') === 'Asisten Lab'){
            return redirect()->route('aslab.lab.index')->with('success', 'Lab berhasil ditambahkan.');
        }else{
            return back()->with('error', 'delete unsuccessfully');
        }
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
        $lab = Lab::findOrFail($id);
        $labs = Lab::all();
        $availability = app(LabAvailabilityService::class);
        $statusLab = $availability->ringkasan();
        $jadwalTersisa = $availability->jadwalTersisa();

        if(session('active_role') === 'Admin'){
            return view('admin.statuslab', compact('labs', 'lab', 'statusLab', 'jadwalTersisa'));
        }else if(session('active_role') === 'Asisten Lab'){
            return view('aslab.lab', compact('labs', 'lab', 'statusLab', 'jadwalTersisa'));
        }else{
            return back()->with('error', 'delete unsuccessfully');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lab $lab)
    {
        $validated = $request->validate([
            'kode_lab' => 'required|string|max:255',
            'nama_lab' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'lokasi' => 'required|string|max:255',
            'fasilitas' => 'nullable|array',
        ]);

        $validated['fasilitas'] = $request->has('fasilitas')
        ? implode(', ', array_filter($request->fasilitas))
        : '';

        $lab->update($validated);

        return back()->with('success', 'Data lab diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lab = Lab::findOrFail($id);
        $lab->delete();
        if(session('active_role') === 'Admin'){
            return redirect()->route('admin.lab.index')->with('success', 'deleted successfully');
        }else if(session('active_role') === 'Asisten Lab'){
            return redirect()->route('aslab.lab.index')->with('success', 'deleted successfully');
        }else{
            return back()->with('error', 'delete unsuccessfully');
        }
    }
}
