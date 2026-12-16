<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PublicLabController extends Controller
{
    public function homepage(){
        $lab = Lab::with([
            'peminjamans'=> function ($query){
                $query->whereDate('tanggal_peminjaman', today())->whereIn('status',['pending','disetujui'])->latest();
            },'peminjamans.user',
        ])->orderBy('nama_lab')->get();
        return view('welcome', compact('lab'));
    }
}
