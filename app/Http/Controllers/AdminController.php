<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // public function akun(){
    //     $roleAktif ='admin';
    //     return view('admin.akun',['role' => $roleAktif]);
    // } 
    public function semuaAkun(){
        $akun = User::select('*')->get();
        $akundeleted = User::onlyTrashed()->get();
        return view('admin.akun',compact('akun','akundeleted'));
    }
    public function delete($nim_nip){
        $dataUser = User::where('nim_nip', $nim_nip)->first();
        if(!$dataUser){
            return redirect ('admin.akun')->route('admin.akun')->with('error', 'Gagal Menghapus Akun');
        }else{
            $dataUser->delete();
            return redirect()->route('admin.akun')->with('success',"Akun {$dataUser->name} berhasil dihapus");
        }
    }
    public function riwayat(Request $request){
        $riwayatPeminjaman = Peminjaman::with(['user', 'lab'])->where('created_at', '>=', today())->orderBy('created_at', 'desc')->limit(15)->get();
        $penggunaBaru = User::where('created_at', '>=', today())->orderBy('created_at','desc')->get();
        // hitung jumlah per status
        $counts = [
            'semua'     => Peminjaman::whereIn('status', ['disetujui', 'ditolak', 'pending'])->count(),
            'disetujui' => Peminjaman::where('status', 'disetujui')->count(),
            'ditolak'   => Peminjaman::where('status', 'ditolak')->count(),
            'pending'   => Peminjaman::where('status', 'pending')->count(),
        ];

        // filter berdasarkan status
        $status = $request->status;
        $query = Peminjaman::with(['user', 'lab', 'labAlternatif', 'verifikator'])
            ->whereIn('status', ['disetujui', 'ditolak', 'pending'])
            ->orderBy('tanggal_peminjaman', 'desc')
            ->orderBy('jam_mulai', 'desc');

        if ($status === 'disetujui') {
            $query->where('status', 'disetujui');
        } elseif ($status === 'ditolak') {
            $query->where('status', 'ditolak');
        }   elseif($status === 'pending') {
            $query->where('status', 'pending');
        }
        $riwayats = $query->get();
        return view('admin.riwayat', compact('riwayats', 'status', 'counts','riwayatPeminjaman', 'penggunaBaru'));
    }

    public function restore($nim_nip){
        $user = User::onlyTrashed()->where('nim_nip', $nim_nip)->first();
        if(!$user){
            return redirect()->route('admin.akun')->with('error',"Gagal Melakukan Pemulihan Akun {$user->name}");
        }   
        $user->restore();
        return redirect()->route('admin.akun')->with('success',"Berhasil Memulihkan akun {$user->name}");
    }
    public function edit($nim_nip){
        $akun = User::get();
        $akundeleted = User::onlyTrashed()->get();
        $editUser = User::where('nim_nip', $nim_nip)->first();
        $roles = Role::select('nama_role')->get();
        return view('admin.akun', compact('akun', 'akundeleted', 'editUser','roles'));
    }
    public function update(Request $request, $nim_nip){
        $user = User::where('nim_nip', $nim_nip)->first();
        $data = $request->validate([
            'nim_nip' =>
            [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'nim_nip')->ignore($user->id),
            ],
            'name' => 'required|string|max:100',
            'email'=>
            [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email',)->ignore($user->id),
            ],
            'no_wa'=> 'required|numeric|digits_between:10,15',
            'kelas_jurusan' => ['required', Rule::in(config('akademik.kelas'))],
            'angkatan' => ['required', Rule::in(config('akademik.angkatan'))],
        ]);
        $roleAslab = Role::where('nama_role', 'Asisten Lab')->first();
        if($roleAslab !== null){
            if($request->has('roles')){
                $sudahPunyaRole = $user->roles()->where('roles.id', $roleAslab->id)->exists();
                if(!$sudahPunyaRole){
                    $user->roles()->attach($roleAslab->id);
                }
            }else{
                $user->roles()->detach($roleAslab->id);
            }
        }

        $user->update($data);
        
        return redirect()->route('admin.akun')->with('success',"Akun {$user->name} berhasil diperbarui");
    }
}
