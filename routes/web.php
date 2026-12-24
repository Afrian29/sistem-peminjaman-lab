<?php

use App\Http\Controllers\AslabController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\PublicLabController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RoleSwitchController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\JadwalTetapController;

//ADMIN
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/akun', [AdminController::class, 'semuaAkun'])->name('akun');
    Route::post('/delete/{nim_nip}', [AdminController::class, 'delete'])->name('delete');
    Route::get('/riwayat-peminjaman', [AdminController::class, 'riwayatPeminjaman'])->name('riwayat-peminjaman');    Route::post('/restore/{nim_nip}', [AdminController::class, 'restore'])->name('restore');
    Route::get('/akun/edit/{nim_nip}', [AdminController::class, 'edit'])->name('akun.edit');
    Route::put('/akun/{nim_nip}', [AdminController::class, 'update'])->name('akun.update');
    route::resource('lab', LabController::class);
    Route::patch('/labs/{lab}/toggle', [LabController::class, 'toggle'])->name('labs.toggle');
});

//ASLAB
Route::middleware(['auth', 'role:Asisten Lab'])->prefix('aslab')->name('aslab.')->group(function () {
    Route::get('/', [AslabController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [AslabController::class, 'dashboard'])->name('dashboard.alias');
    Route::get('/pengajuan', [AslabController::class, 'pengajuan'])->name('pengajuan');
    Route::get('/status-lab', [AslabController::class, 'statuslab'])->name('status-lab');
    Route::get('/jadwal-tetap', [AslabController::class, 'jadwaltetap'])->name('jadwal-tetap');
    Route::get('/riwayat-peminjaman', [AslabController::class, 'RiwayatPeminjaman'])->name('riwayat-peminjaman');
    // CRUD Lab
    route::resource('lab', LabController::class);
    Route::patch('/labs/{lab}/toggle', [LabController::class, 'toggle'])->name('labs.toggle');

    Route::resource('jadwal-tetap', JadwalTetapController::class);

    Route::patch('/pengajuan/{peminjaman}/setujui', [AslabController::class, 'setujui'])->name('pengajuan.setujui');
    Route::patch('/pengajuan/{peminjaman}/tolak', [AslabController::class, 'tolak'])->name('pengajuan.tolak');

    Route::get('/akun', [AslabController::class, 'akun'])->name('akun');



    Route::put('/akun/profil', [AslabController::class, 'updateProfil'])->name('akun.profil');
    Route::put('/akun/password', [AslabController::class, 'updatePassword'])->name('akun.password');

    Route::post('/jadwal-tetap/import', [JadwalTetapController::class, 'import'])->name('jadwal-tetap.import');

    //SEPUTAR DAFTAR AKUN YANG GUE BUAT
    Route::get('/daftar-akun', [AslabController::class, 'daftarAkun'])->name('daftar-akun');
    Route::get('/daftar-akun/edit/{nim_nip}', [AslabController::class, 'editDaftarAkun'])->name('daftar-akun.edit');
    Route::put('/daftar-akun/{nim_nip}', [AslabController::class, 'updateDaftarAkun'])->name('daftar-akun.update');
    Route::delete('/daftar-akun/{nim_nip}', [AslabController::class, 'destroyDaftarAkun'])->name('daftar-akun.destroy');
});


//MAHASISWA
Route::middleware(['auth', 'role:Mahasiswa'])->prefix("mahasiswa")->name('mahasiswa.')->group(function () {
    Route::get('/beranda', [MahasiswaController::class, 'beranda'])->name('beranda');
    Route::get('/riwayat', [MahasiswaController::class, 'riwayat'])->name('riwayat');
    Route::get('/status-lab', [MahasiswaController::class, 'statusLab'])->name('status-lab');
    Route::get('/notifikasi', [MahasiswaController::class, 'notifikasi'])->name('notifikasi');
    Route::get('/akun', [MahasiswaController::class, 'akun'])->name('akun');
    Route::put('/akun/profil', [MahasiswaController::class, 'updateProfil'])->name('akun.profil');
    Route::put('/akun/password', [MahasiswaController::class, 'updatePassword'])->name('akun.password');

    //bagian pengajuan peminjaman
    Route::get('/ajukan-peminjaman', [MahasiswaController::class, 'ajukan'])->name('ajukan');
    Route::post('/ajukan-peminjaman', [MahasiswaController::class, 'storeAjukan'])->name('ajukan.store');

    //konfirmasi & batalkan jadwal tetap / peminjaman
    Route::post('/jadwal-tetap/{jadwal}/konfirmasi', [MahasiswaController::class, 'konfirmasiJadwal'])->name('jadwal.konfirmasi');
    Route::post('/jadwal-tetap/{jadwal}/batalkan', [MahasiswaController::class, 'batalkanJadwal'])->name('jadwal.batalkan');
    Route::post('/peminjaman/{peminjaman}/batalkan', [MahasiswaController::class, 'batalkanPeminjaman'])->name('peminjaman.batalkan');
    Route::post('/peminjaman/{peminjaman}/ambil-kunci', [MahasiswaController::class, 'ambilKunci'])->name('peminjaman.ambil-kunci');
    Route::post('/peminjaman/{peminjaman}/kembalikan-kunci', [MahasiswaController::class, 'kembalikanKunci'])->name('peminjaman.kembalikan-kunci');
});
// Global //
Route::get('/laboratorium', [PublicLabController::class, 'homepage'])->name('welcome');
Route::get('/', [PublicLabController::class, 'homepage'])->name('welcome');

//AUTH
// Register
Route::get('/register', [RegisterController::class, 'form']);
Route::post('/register', [RegisterController::class, 'registration']);
// Login
Route::get('/login', [LoginController::class, 'form'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
//lupa password
Route::get('/lupa-password', [LoginController::class, 'lupaForm']);
Route::post('/lupa-password', [LoginController::class, 'lupaSubmit']);
//Ganti role    
Route::post('/switch-role', [RoleSwitchController::class, 'switch'])->middleware('auth')->name('role.switch');