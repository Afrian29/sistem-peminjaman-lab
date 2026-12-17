<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\Peminjaman;
use App\Services\LabAvailabilityService;
use Illuminate\Http\Request;

class PublicLabController extends Controller
{
    public function homepage(){
        $lab = Lab::with([
            'peminjamans'=> function ($query){
                $query->whereDate('tanggal_peminjaman', today())->whereIn('status',['pending','disetujui'])->latest();
            },'peminjamans.user',
        ])->orderBy('nama_lab')->get();
        // Sumber status yang sama dengan beranda mahasiswa, agar homepage dan
        // beranda tidak pernah berbeda pendapat soal status lab.
        $statusLab = app(LabAvailabilityService::class)->ringkasan();
        return view('welcome', compact('lab', 'statusLab'));
    }
}
