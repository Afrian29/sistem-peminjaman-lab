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
    public function riwayatPeminjaman(Request $request)
    {
        $riwayatPeminjaman = Peminjaman::with(['user', 'lab', 'verifikator'])->where('created_at', '>=', today())->orderBy('created_at', 'desc')->limit(15)->get();
        $penggunaBaru = User::where('created_at', '>=', today())->orderBy('created_at','desc')->get();

        $status = $request->query('status');
        $statusList = ['disetujui', 'ditolak', 'selesai', 'dibatalkan'];
        $all = Peminjaman::with(['user', 'lab', 'labAlternatif', 'verifikator', 'logKunci'])
            ->whereIn('status', $statusList)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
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
        return view('admin.riwayat', compact('riwayats', 'status', 'counts', 'riwayatPeminjaman', 'penggunaBaru'));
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
